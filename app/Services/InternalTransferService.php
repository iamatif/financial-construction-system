<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\InternalTransfer;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class InternalTransferService
{
    /**
     * Move money between two accounts inside an atomic transaction.
     * Debits the source, credits the destination, and rejects overdrafts.
     *
     * @throws \RuntimeException
     */
    public function create(array $data): InternalTransfer
    {
        return DB::transaction(function () use ($data) {
            $amount = (float) $data['amount'];

            if ($data['from_account_id'] == $data['to_account_id']) {
                throw new \RuntimeException('Source and destination accounts cannot be the same.');
            }

            $this->assertSufficientBalance($data['from_account_id'], $amount);

            $this->adjustBalance($data['from_account_id'], -$amount);
            $this->adjustBalance($data['to_account_id'], $amount);

            return InternalTransfer::create($data);
        });
    }

    /**
     * Reverse an existing transfer (full undo).
     *
     * @throws \RuntimeException
     */
    public function reverse(InternalTransfer $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            $amount = (float) $transfer->amount;

            // Credit back the original source and debit the original destination.
            $this->adjustBalance($transfer->from_account_id, $amount);
            $this->adjustBalance($transfer->to_account_id, -$amount);

            $transfer->delete();
        });
    }

    /**
     * Row-locked, race-safe balance mutation during a transaction.
     */
    protected function adjustBalance(int $accountId, float $delta): void
    {
        if ($delta == 0) {
            return;
        }

        DB::table('bank_accounts')
            ->where('id', $accountId)
            ->lockForUpdate()
            ->update(['current_balance' => DB::raw('current_balance + ' . $this->sqlFloat($delta))]);
    }

    /**
     * Ensure the source account has enough balance before moving money out.
     */
    protected function assertSufficientBalance(int $accountId, float $amount): void
    {
        $account = BankAccount::find($accountId);
        if (!$account) {
            throw new ModelNotFoundException('Source account not found.');
        }

        $balance = (float) $account->current_balance;
        if ($amount > $balance) {
            throw new \RuntimeException(
                'Insufficient balance in the source account (available: ' . number_format($balance, 2) . ').'
            );
        }
    }

    protected function sqlFloat(float $value): string
    {
        return number_format(round($value, 2), 2, '.', '');
    }
}
