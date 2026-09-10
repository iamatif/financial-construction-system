<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\bill;
use App\Models\Party;
use App\Models\payment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentService
{
    /**
     * Create a payment and sync every dependent ledger (bank, party, bill)
     * inside a single atomic transaction so nothing can drift apart.
     *
     * @throws \RuntimeException
     */
    public function create(array $data, ?UploadedFile $proof = null): payment
    {
        return DB::transaction(function () use ($data, $proof) {
            $amount = (float) $data['amount'];

            $this->assertAccountFunds($data['bank_account_id'], $amount);
            $this->assertPartyOutstanding($data['party_id'], $amount);

            if (! empty($data['bill_id'])) {
                $this->assertNotOverpay($data['bill_id'], $amount);
            }

            $data['payment_no'] = $data['payment_no'] ?: $this->nextPaymentNo();
            if ($proof) {
                $data['payment_proof'] = $proof->store('payments/proofs', 'public');
            }

            // Debit the source account (Bank or Cash).
            $this->adjustAccount($data['bank_account_id'], -$amount);
            // Settle the party's outstanding balance.
            $this->adjustParty($data['party_id'], -$amount);

            $payment = payment::create($data);

            // Reflect payment against the bill (if provided).
            if (! empty($data['bill_id'])) {
                $this->syncBill($data['bill_id']);
            }

            return $payment;
        });
    }

    /**
     * Update a payment and re-sync bank, party and (possibly two) bills.
     *
     * @throws \RuntimeException
     */
    public function update(payment $payment, array $data, ?UploadedFile $proof = null): payment
    {
        return DB::transaction(function () use ($payment, $data, $proof) {
            $oldAmount = (float) $payment->amount;
            $newAmount = (float) $data['amount'];
            $delta = $newAmount - $oldAmount;
            $oldBillId = $payment->bill_id;
            $newBillId = $data['bill_id'] ?? null;

            // Validate the new state before mutating anything. When the source
            // account/party is unchanged, the old payment is reversed first, so
            // only the delta is actually withdrawn — check against the delta rather
            // than the full amount to avoid rejecting valid increases.
            $accountDelta = ($data['bank_account_id'] == $payment->bank_account_id)
                ? $newAmount - $oldAmount
                : $newAmount;
            $partyDelta = ($data['party_id'] == $payment->party_id)
                ? $newAmount - $oldAmount
                : $newAmount;

            $this->assertAccountFunds($data['bank_account_id'], $accountDelta);
            $this->assertPartyOutstanding($data['party_id'], $partyDelta);
            if ($newBillId) {
                $this->assertNotOverpay($newBillId, $newAmount, $payment->id);
            }

            // Reverse the old ledger impact, then apply the new one. Doing a full
            // reverse + re-apply (instead of just the delta) is safe even when the
            // source account, party or amount all change at once.
            if ($oldAmount > 0) {
                $this->adjustAccount($payment->bank_account_id, $oldAmount);
                $this->adjustParty($payment->party_id, $oldAmount);
            }
            $this->adjustAccount($data['bank_account_id'], -$newAmount);
            $this->adjustParty($data['party_id'], -$newAmount);

            if ($proof) {
                if ($payment->payment_proof) {
                    Storage::disk('public')->delete($payment->payment_proof);
                }
                $data['payment_proof'] = $proof->store('payments/proofs', 'public');
            } elseif (! array_key_exists('payment_proof', $data) || $data['payment_proof'] === '') {
                unset($data['payment_proof']);
            }

            $payment->fill($data);
            $payment->save();

            // Re-sync the old bill and/or new bill to keep paid/balance/status correct.
            if ($oldBillId) {
                $this->syncBill($oldBillId);
            }
            if ($newBillId && $newBillId != $oldBillId) {
                $this->syncBill($newBillId);
            }

            return $payment->fresh();
        });
    }

    /**
     * Delete a payment and reverse every ledger impact inside a transaction.
     */
    public function delete(payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $amount = (float) $payment->amount;
            $billId = $payment->bill_id;

            // Restore the source account + party outstanding.
            $this->adjustAccount($payment->bank_account_id, $amount);
            $this->adjustParty($payment->party_id, $amount);

            if ($payment->payment_proof) {
                Storage::disk('public')->delete($payment->payment_proof);
            }

            // Remove the row first so the bill's payment sum excludes it, then re-sync.
            $payment->delete();

            if ($billId) {
                $this->syncBill($billId);
            }
        });
    }

    /**
     * Recompute a bill's paid_amount, balance_amount and status from its payments.
     * Uses the bill's own saving hook (bill model) which already keeps
     * balance and status in sync with total/paid.
     */
    public function syncBill(int $billId): void
    {
        $bill = bill::find($billId);
        if (! $bill) {
            return;
        }

        $paid = (float) $bill->payments()->sum('amount');
        $bill->paid_amount = $paid;
        $bill->save();
    }

    /**
     * Row-locked, race-safe mutation of a bank/cash account balance.
     */
    public function adjustAccount(int $accountId, float $delta): void
    {
        if ($delta == 0) {
            return;
        }

        $account = BankAccount::find($accountId);
        if (! $account) {
            throw new ModelNotFoundException('Source account not found.');
        }

        DB::table('bank_accounts')
            ->where('id', $accountId)
            ->lockForUpdate()
            ->update(['current_balance' => DB::raw('current_balance + '.$this->sqlFloat($delta))]);
    }

    /**
     * Row-locked, race-safe mutation of a party's outstanding balance.
     */
    public function adjustParty(int $partyId, float $delta): void
    {
        if ($delta == 0) {
            return;
        }

        DB::table('parties')
            ->where('id', $partyId)
            ->lockForUpdate()
            ->update(['current_outstanding' => DB::raw('current_outstanding + '.$this->sqlFloat($delta))]);
    }

    /**
     * Pre-flight checks (throw \RuntimeException, surfaceError upstream).
     */
    protected function assertAccountFunds(int $accountId, float $amount): void
    {
        $balance = (float) BankAccount::findOrFail($accountId)->current_balance;
        if ($amount > $balance) {
            throw new \RuntimeException('Insufficient balance in the selected account.');
        }
    }

    protected function assertPartyOutstanding(int $partyId, float $amount): void
    {
        $outstanding = (float) Party::findOrFail($partyId)->current_outstanding;
        if ($amount > $outstanding) {
            throw new \RuntimeException('Payment amount exceeds the party\'s outstanding balance.');
        }
    }

    protected function assertNotOverpay(int $billId, float $amount, ?int $ignorePaymentId = null): void
    {
        $bill = bill::findOrFail($billId);
        $alreadyPaid = (float) $bill->payments()
            ->when($ignorePaymentId, fn ($q) => $q->where('id', '!=', $ignorePaymentId))
            ->sum('amount');

        $remaining = (float) $bill->total_amount - $alreadyPaid;

        if ($amount > $remaining) {
            throw new \RuntimeException(
                'Payment amount exceeds the remaining bill balance ('.number_format($remaining, 2).').'
            );
        }
    }

    protected function sqlFloat(float $value): string
    {
        return number_format(round($value, 2), 2, '.', '');
    }

    public function nextPaymentNo(): string
    {
        $last = payment::withTrashed()->orderByDesc('id')->value('payment_no');
        $num = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $num = ((int) $m[1]) + 1;
        } else {
            $num = payment::withTrashed()->count() + 1;
        }

        return 'PAY-'.str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
