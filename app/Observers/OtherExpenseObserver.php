<?php

namespace App\Observers;

use App\Models\BankAccount;
use App\Models\other_expense;

class OtherExpenseObserver
{
    /**
     * Direct Payment: creating an expense withdraws money from the selected
     * bank/cash account, so its current balance must go DOWN.
     */
    public function created(other_expense $expense): void
    {
        if ($expense->amount > 0 && $expense->bankAccount) {
            $expense->bankAccount->decrement('current_balance', (float) $expense->amount);
        }
    }

    /**
     * When the amount or source account is edited, move only the difference and
     * handle the case where the source account changed (full reverse + re-apply).
     */
    public function updating(other_expense $expense): void
    {
        $oldAccountId = $expense->getOriginal('bank_account_id');
        $oldAmount = (float) $expense->getOriginal('amount');
        $newAmount = (float) $expense->amount;

        if ($oldAccountId == $expense->bank_account_id) {
            // Same account: adjust by the difference.
            $delta = $newAmount - $oldAmount;
            if ($delta != 0 && $expense->bankAccount) {
                $expense->bankAccount->decrement('current_balance', $delta);
            }
            return;
        }

        // Source account changed: refund the old account, charge the new one.
        $oldAccount = $this->findAccount($oldAccountId);
        if ($oldAccount && $oldAmount > 0) {
            $oldAccount->increment('current_balance', $oldAmount);
        }
        if ($expense->bankAccount && $newAmount > 0) {
            $expense->bankAccount->decrement('current_balance', $newAmount);
        }
    }

    /**
     * Deleting an expense refunds the money back into the account.
     */
    public function deleted(other_expense $expense): void
    {
        if ($expense->amount > 0 && $expense->bankAccount) {
            $expense->bankAccount->increment('current_balance', (float) $expense->amount);
        }
    }

    /**
     * Restoring a deleted expense re-charges the money out of the account.
     */
    public function restored(other_expense $expense): void
    {
        if ($expense->amount > 0 && $expense->bankAccount) {
            $expense->bankAccount->decrement('current_balance', (float) $expense->amount);
        }
    }

    private function findAccount(int $id): ?BankAccount
    {
        return BankAccount::withTrashed()->find($id);
    }
}
