<?php

namespace App\Observers;

use App\Models\CompanyFund;
use App\Models\BankAccount;
use Illuminate\Support\Facades\DB;

class CompanyFundObserver
{
    /**
     * When a new fund is received, increase the linked bank account balance.
     */
    public function created(CompanyFund $fund): void
    {
        if (!$fund->bank_account_id) {
            return;
        }

        DB::table('bank_accounts')
            ->where('id', $fund->bank_account_id)
            ->lockForUpdate()
            ->increment('current_balance', $fund->amount);
    }

    /**
     * When a fund is deleted (hard), decrease the linked bank account balance.
     */
    public function deleted(CompanyFund $fund): void
    {
        if (!$fund->bank_account_id) {
            return;
        }

        DB::table('bank_accounts')
            ->where('id', $fund->bank_account_id)
            ->lockForUpdate()
            ->decrement('current_balance', $fund->amount);
    }

    /**
     * When a fund is restored from soft-delete, re-apply the balance increment.
     */
    public function restored(CompanyFund $fund): void
    {
        if (!$fund->bank_account_id) {
            return;
        }

        DB::table('bank_accounts')
            ->where('id', $fund->bank_account_id)
            ->lockForUpdate()
            ->increment('current_balance', $fund->amount);
    }

    /**
     * When a fund's amount is changed, adjust the bank balance by the difference.
     */
    public function updated(CompanyFund $fund): void
    {
        if (!$fund->bank_account_id) {
            return;
        }

        if ($fund->isDirty('amount') || $fund->isDirty('bank_account_id')) {
            $originalAmount = $fund->getOriginal('amount') ?? 0;
            $originalBank = $fund->getOriginal('bank_account_id');

            // Reverse the original contribution
            if ($originalBank) {
                DB::table('bank_accounts')
                    ->where('id', $originalBank)
                    ->lockForUpdate()
                    ->decrement('current_balance', $originalAmount);
            }

            // Apply the new contribution
            DB::table('bank_accounts')
                ->where('id', $fund->bank_account_id)
                ->lockForUpdate()
                ->increment('current_balance', $fund->amount);
        }
    }
}
