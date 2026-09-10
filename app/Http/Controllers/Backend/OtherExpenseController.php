<?php

namespace App\Http\Controllers\Backend;

use App\Models\other_expense;
use App\Models\BankAccount;
use App\Models\Site;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Http\Requests\OtherExpenseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OtherExpenseController
{
    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $query = other_expense::with(['site', 'bankAccount']);

        if ($request->has('site_id') && $request->get('site_id')) {
            $query->where('site_id', $request->get('site_id'));
        }
        if ($request->has('category') && $request->get('category')) {
            $query->where('category', $request->get('category'));
        }
        if ($request->has('from') && $request->get('from')) {
            $query->whereDate('expense_date', '>=', $request->get('from'));
        }
        if ($request->has('to') && $request->get('to')) {
            $query->whereDate('expense_date', '<=', $request->get('to'));
        }

        $expenses = $query->orderByDesc('expense_date')->paginate(15)->withQueryString();

        $summary = (object) [
            'total' => (float) other_expense::sum('amount'),
            'count' => other_expense::count(),
            'categories' => other_expense::select('category')->distinct()->pluck('category')->filter(),
        ];

        $sites = Site::orderBy('name')->get();

        return view('backend.other_expenses.index', compact('expenses', 'currency', 'summary', 'sites'));
    }

    public function create()
    {
        $sites = Site::orderBy('name')->get();
        $accounts = BankAccount::orderBy('account_name')->get();
        $currency = AppSetting::get('currency', 'Rs');

        return view('backend.other_expenses.create', compact('sites', 'accounts', 'currency'));
    }

    public function store(OtherExpenseRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('other-expenses/receipts', 'public');
        }

        $expense = other_expense::create($data); // observer decreases the account balance

        $this->log('created', $expense);

        return redirect()->route('other_expenses.index')->with('success', 'Site expense recorded and account balance updated.');
    }

    public function show(other_expense $otherExpense)
    {
        $currency = AppSetting::get('currency', 'Rs');
        $otherExpense->load(['site', 'bankAccount']);

        return view('backend.other_expenses.show', compact('otherExpense', 'currency'));
    }

    public function edit(other_expense $otherExpense)
    {
        $sites = Site::orderBy('name')->get();
        $accounts = BankAccount::orderBy('account_name')->get();
        $currency = AppSetting::get('currency', 'Rs');

        return view('backend.other_expenses.edit', compact('otherExpense', 'sites', 'accounts', 'currency'));
    }

    public function update(OtherExpenseRequest $request, other_expense $otherExpense)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            if ($otherExpense->attachment) {
                Storage::disk('public')->delete($otherExpense->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('other-expenses/receipts', 'public');
        } else {
            unset($data['attachment']);
        }

        $otherExpense->update($data); // observer adjusts the account balance (delta)
        $otherExpense->refresh();

        $this->log('updated', $otherExpense);

        return redirect()->route('other_expenses.show', $otherExpense->id)->with('success', 'Expense updated and account balance adjusted.');
    }

    public function destroy(other_expense $otherExpense)
    {
        if ($otherExpense->attachment) {
            Storage::disk('public')->delete($otherExpense->attachment);
        }

        $this->log('deleted', $otherExpense);
        $otherExpense->delete(); // observer refunds the account balance

        return redirect()->route('other_expenses.index')->with('success', 'Expense deleted and money returned to account.');
    }

    private function log($action, other_expense $expense)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $expense->id,
            'model_name' => 'other_expense',
            'new_values' => json_encode([
                'site' => optional($expense->site)->name,
                'category' => $expense->category,
                'amount' => $expense->amount,
                'date' => $expense->expense_date ? $expense->expense_date->toDateString() : null,
            ]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
