<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use App\Models\AppSetting;
use App\Models\BankAccount;
use App\Models\CompanyFund;
use App\Models\other_expense;
use App\Models\payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class BankAccountController
{
    public function index()
    {
        $accounts = BankAccount::orderBy('account_name')->get();

        $summary = (object) [
            'total_balance' => BankAccount::sum('current_balance'),
            'bank_balance' => BankAccount::where('type', 'bank')->sum('current_balance'),
            'cash_balance' => BankAccount::where('type', 'cash')->sum('current_balance'),
            'bank_count' => BankAccount::where('type', 'bank')->count(),
            'cash_count' => BankAccount::where('type', 'cash')->count(),
            'accounts' => BankAccount::count(),
        ];

        return view('backend.bank_accounts.index', compact('accounts', 'summary'));
    }

    public function create()
    {
        return view('backend.bank_accounts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'account_name' => 'required|string|max:255',
            'type' => 'required|in:bank,cash',
            'account_no' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'branch_code' => 'nullable|string|max:255',
            'opening_balance' => 'required|numeric|min:0',
        ]);

        $account = BankAccount::create($data);

        $this->log('created', $account);

        return redirect()->route('bank_accounts.index')->with('success', 'Account created successfully.');
    }

    public function edit($id)
    {
        $account = BankAccount::findOrFail($id);
        $hasTransactions = $account->current_balance != $account->opening_balance;

        return view('backend.bank_accounts.edit', compact('account', 'hasTransactions'));
    }

    public function update(Request $request, $id)
    {
        $account = BankAccount::findOrFail($id);

        $rules = [
            'account_name' => 'required|string|max:255',
            'type' => 'required|in:bank,cash',
            'account_no' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'branch_code' => 'nullable|string|max:255',
        ];

        if ($account->current_balance == $account->opening_balance) {
            $rules['opening_balance'] = 'required|numeric|min:0';
        }

        $data = $request->validate($rules);

        if (isset($data['opening_balance'])) {
            $diff = $account->current_balance - $account->opening_balance;
            $account->update($data);
            $account->current_balance = $account->opening_balance + $diff;
            $account->save();
        } else {
            $account->update($data);
        }

        $this->log('updated', $account);

        return redirect()->route('bank_accounts.index')->with('success', 'Account updated successfully.');
    }

    public function destroy($id)
    {
        $account = BankAccount::findOrFail($id);

        $this->log('deleted', $account);
        $account->delete();

        return redirect()->route('bank_accounts.index')->with('success', 'Account deleted successfully.');
    }

    /**
     * Build a combined transaction list for a single account's ledger.
     *
     * Returns a collection of rows each with: date, type, ref, description,
     * debit (out), credit (in), balance. Also returns the closing balance.
     */
    private function buildLedger(BankAccount $account)
    {
        $currency = AppSetting::get('currency', 'Rs');

        // Opening balance as starting point
        $transactions = collect([
            (object) [
                'date' => $account->created_at ? $account->created_at->toDateString() : 'Opening',
                'type' => 'opening',
                'ref' => '—',
                'description' => 'Opening Balance',
                'debit' => 0,
                'credit' => (float) $account->opening_balance,
                'sort' => '0000-00-00 00:00:00',
            ],
        ]);

        // Money IN: company funds received into this account
        $funds = CompanyFund::where('bank_account_id', $account->id)
            ->orderBy('received_date')->orderBy('id')
            ->get(['id', 'amount', 'received_date', 'ref_no'])
            ->map(function ($fund) {
                return (object) [
                    'date' => $fund->received_date,
                    'type' => 'fund',
                    'ref' => $fund->ref_no ?: '#F'.$fund->id,
                    'description' => 'Received Fund',
                    'debit' => 0,
                    'credit' => (float) $fund->amount,
                    'sort' => $fund->received_date.' 00:00:00'.str_pad((string) $fund->id, 6, '0', STR_PAD_LEFT),
                ];
            });

        // Money OUT: bill payments made from this account
        $payments = payment::where('bank_account_id', $account->id)
            ->orderBy('payment_date')->orderBy('id')
            ->get(['id', 'amount', 'payment_date', 'payment_no', 'notes'])
            ->map(function ($p) {
                return (object) [
                    'date' => $p->payment_date,
                    'type' => 'payment',
                    'ref' => $p->payment_no ?: '#P'.$p->id,
                    'description' => $p->notes ?: 'Bill Payment',
                    'debit' => (float) $p->amount,
                    'credit' => 0,
                    'sort' => $p->payment_date.' 00:00:00'.str_pad((string) $p->id, 6, '0', STR_PAD_LEFT),
                ];
            });

        // Money OUT: other expenses paid from this account
        $expenses = other_expense::where('bank_account_id', $account->id)
            ->orderBy('expense_date')->orderBy('id')
            ->get(['id', 'amount', 'expense_date', 'category', 'description'])
            ->map(function ($e) {
                return (object) [
                    'date' => $e->expense_date,
                    'type' => 'expense',
                    'ref' => '#E'.$e->id,
                    'description' => $e->description ?: ($e->category ?: 'Other Expense'),
                    'debit' => (float) $e->amount,
                    'credit' => 0,
                    'sort' => $e->expense_date.' 00:00:00'.str_pad((string) $e->id, 6, '0', STR_PAD_LEFT),
                ];
            });

        $transactions = $transactions->concat($funds)->concat($payments)->concat($expenses);

        $transactions = $transactions->sortBy('sort')->values();

        // Compute running balance
        $balance = 0;
        $transactions->transform(function ($row) use (&$balance, $currency) {
            $balance += (float) $row->credit - (float) $row->debit;
            $row->balance = $balance;
            $row->currency = $currency;

            return $row;
        });

        return $transactions;
    }

    public function ledger($id)
    {
        $account = BankAccount::withTrashed()->findOrFail($id);
        $transactions = $this->buildLedger($account);
        $currency = AppSetting::get('currency', 'Rs');

        $totals = (object) [
            'in' => $transactions->sum('credit'),
            'out' => $transactions->sum('debit'),
            'closing' => $account->current_balance,
        ];

        return view('backend.bank_accounts.ledger', compact('account', 'transactions', 'currency', 'totals'));
    }

    public function ledgerExport($id, $format = 'pdf')
    {
        $account = BankAccount::withTrashed()->findOrFail($id);
        $transactions = $this->buildLedger($account);
        $currency = AppSetting::get('currency', 'Rs');

        $rows = $transactions->map(function ($t) {
            return [
                'date' => $t->date,
                'type' => ucfirst($t->type),
                'ref' => $t->ref,
                'description' => $t->description,
                'in' => number_format($t->credit, 2),
                'out' => number_format($t->debit, 2),
                'balance' => number_format($t->balance, 2),
            ];
        });

        switch ($format) {
            case 'excel':
            case 'xls':
                return $this->ledgerExportExcel($rows, $account);
            case 'csv':
                return $this->ledgerExportCsv($rows, $account);
            case 'txt':
                return $this->ledgerExportText($rows, $account, $currency);
            case 'pdf':
            default:
                return view('backend.bank_accounts.ledger_pdf', compact('account', 'transactions', 'currency'));
        }
    }

    private function ledgerExportExcel($rows, $account)
    {
        $thead = '<tr>'.implode('', array_map(fn ($c) => "<th>{$c}</th>", array_keys((array) $rows->first() ?: []))).'</tr>';
        $tbody = '';
        foreach ($rows as $row) {
            $cells = '';
            foreach ($row as $value) {
                $cells .= "<td>{$value}</td>";
            }
            $tbody .= "<tr>{$cells}</tr>";
        }
        $html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">'
            .'<head><meta charset="UTF-8"><style>table{border-collapse:collapse}th,td{border:1px solid #000;padding:5px}</style></head>'
            ."<body><table>{$thead}{$tbody}</table></body></html>";

        return Response::make($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="ledger_'.$account->id.'.xls"',
        ]);
    }

    private function ledgerExportCsv($rows, $account)
    {
        $filename = 'ledger_'.$account->id.'_'.date('Y-m-d').'.csv';
        $handle = fopen('php://temp', 'w');
        fputcsv($handle, array_keys((array) $rows->first() ?: []));
        foreach ($rows as $row) {
            fputcsv($handle, array_values($row));
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function ledgerExportText($rows, $account, $currency)
    {
        $lines = [
            'LEDGER — '.$account->account_name,
            str_repeat('=', 50),
            'Account: '.$account->account_name.' ('.ucfirst($account->type).')',
            'Balance: '.$currency.' '.number_format($account->current_balance, 2),
            '',
        ];
        foreach ($rows as $row) {
            $sign = $row['in'] > 0 ? '+' : '-';
            $amount = $row['in'] > 0 ? $row['in'] : $row['out'];
            $lines[] = $row['date'].' | '.$row['type'].' | '.$row['description'];
            $lines[] = "    Amount: {$sign}{$currency} {$amount}  Balance: {$currency} {$row['balance']}";
        }

        return Response::make(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="ledger_'.$account->id.'.txt"',
        ]);
    }

    private function log($action, $account)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $account->id ?? 0,
            'model_name' => 'bank_account',
            'new_values' => json_encode(['account_name' => $account->account_name ?? '']),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
