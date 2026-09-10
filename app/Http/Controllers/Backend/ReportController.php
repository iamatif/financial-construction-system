<?php

namespace App\Http\Controllers\Backend;

use App\Models\Site;
use App\Models\Party;
use App\Models\bill;
use App\Models\payment;
use App\Models\other_expense;
use App\Models\FundAllocation;
use App\Models\InternalTransfer;
use App\Models\machinery;
use App\Models\BankAccount;
use App\Models\AppSetting;
use App\Exports\ReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController
{
    public function currency()
    {
        return AppSetting::get('currency', 'Rs');
    }

    public function index(Request $request)
    {
        $currency = $this->currency();
        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();
        $accounts = BankAccount::orderBy('account_name')->get();

        return view('backend.reports.index', compact('currency', 'sites', 'parties', 'accounts'));
    }

    /* ------------------------------------------------------------------ *
     *  A. SITE LEDGER  — every rupee in and out of one site, with balance
     *  ------------------------------------------------------------------ */
    protected function buildSiteLedger(int $siteId, ?string $from, ?string $to)
    {
        $currency = $this->currency();
        $site = Site::withTrashed()->findOrFail($siteId);

        $allocations = FundAllocation::where('site_id', $site->id)
            ->when($from, fn($q) => $q->whereDate('allocation_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('allocation_date', '<=', $to))
            ->get(['id', 'amount', 'allocation_date', 'notes'])
            ->map(fn($l) => (object) [
                'sort' => $l->allocation_date . ' 00:00:00' . str_pad((string) $l->id, 6, '0', STR_PAD_LEFT),
                'date' => $l->allocation_date ? $l->allocation_date->toDateString() : '—',
                'description' => $l->notes ?: 'Fund Allocated to Site',
                'category' => 'Fund / Allocation',
                'in' => (float) $l->amount,
                'out' => 0,
                'ref' => '#A' . $l->id,
            ]);

        $payments = payment::where('site_id', $site->id)
            ->when($from, fn($q) => $q->whereDate('payment_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('payment_date', '<=', $to))
            ->get(['id', 'payment_no', 'amount', 'payment_date', 'notes'])
            ->map(fn($p) => (object) [
                'sort' => $p->payment_date . ' 00:00:00' . str_pad((string) $p->id, 6, '0', STR_PAD_LEFT),
                'date' => $p->payment_date ? $p->payment_date->toDateString() : '—',
                'description' => $p->notes ?: ($p->payment_no ?: 'Bill Payment'),
                'category' => 'Payment',
                'in' => 0,
                'out' => (float) $p->amount,
                'ref' => $p->payment_no ?: '#P' . $p->id,
            ]);

        $expenses = other_expense::where('site_id', $site->id)
            ->when($from, fn($q) => $q->whereDate('expense_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('expense_date', '<=', $to))
            ->get(['id', 'category', 'amount', 'expense_date', 'description'])
            ->map(fn($e) => (object) [
                'sort' => $e->expense_date . ' 00:00:00' . str_pad((string) $e->id, 6, '0', STR_PAD_LEFT),
                'date' => $e->expense_date ? $e->expense_date->toDateString() : '—',
                'description' => $e->description ?: ($e->category ?: 'Site Expense'),
                'category' => $e->category ?: 'Expense',
                'in' => 0,
                'out' => (float) $e->amount,
                'ref' => '#E' . $e->id,
            ]);

        $transactions = $allocations->concat($payments)->concat($expenses)
            ->sortBy('sort')->values();

        $balance = 0;
        $transactions->transform(function ($t) use (&$balance) {
            $balance += (float) $t->in - (float) $t->out;
            $t->balance = round($balance, 2);
            return $t;
        });

        $totals = (object) [
            'in' => round($transactions->sum('in'), 2),
            'out' => round($transactions->sum('out'), 2),
            'balance' => round($balance, 2),
        ];

        return (object) compact('currency', 'site', 'transactions', 'totals', 'from', 'to');
    }

    public function siteLedger(Request $request, $id)
    {
        $data = $this->buildSiteLedger((int) $id, $request->get('from'), $request->get('to'));
        return view('backend.reports.site_ledger', (array) $data + ['print' => false]);
    }

    /* ------------------------------------------------------------------ *
     *  B. CONTRACTOR / VENDOR STATEMENT  (Udhaar)  — bills vs payments
     *  ------------------------------------------------------------------ */
    protected function buildPartyStatement(int $partyId, ?string $from, ?string $to)
    {
        $currency = $this->currency();
        $party = Party::withTrashed()->findOrFail($partyId);

        $bills = bill::with('site')
            ->where('party_id', $party->id)
            ->when($from, fn($q) => $q->whereDate('bill_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('bill_date', '<=', $to))
            ->orderBy('bill_date')
            ->get()
            ->map(fn($b) => (object) [
                'date' => $b->bill_date ? $b->bill_date->toDateString() : '—',
                'no' => $b->bill_no,
                'site' => optional($b->site)->name,
                'total' => (float) $b->total_amount,
                'paid' => (float) $b->paid_amount,
                'balance' => (float) $b->balance_amount,
            ]);

        $payments = payment::where('party_id', $party->id)
            ->when($from, fn($q) => $q->whereDate('payment_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('payment_date', '<=', $to))
            ->orderBy('payment_date')
            ->get()
            ->map(fn($p) => (object) [
                'date' => $p->payment_date ? $p->payment_date->toDateString() : '—',
                'no' => $p->payment_no,
                'ref' => $p->ref_no ?: ($p->bill ? $p->bill->bill_no : '—'),
                'amount' => (float) $p->amount,
            ]);

        $billedTotal = $bills->sum('total');
        $paidTotal = $payments->sum('amount');

        $totals = (object) [
            'billed' => round($billedTotal, 2),
            'paid' => round($paidTotal, 2),
            'outstanding' => round($billedTotal - $paidTotal, 2),
        ];

        return (object) compact('currency', 'party', 'bills', 'payments', 'totals', 'from', 'to');
    }

    public function partyStatement(Request $request, $id)
    {
        $data = $this->buildPartyStatement((int) $id, $request->get('from'), $request->get('to'));
        return view('backend.reports.party_statement', (array) $data + ['print' => false]);
    }

    /* ------------------------------------------------------------------ *
     *  C. SITE PROFIT / LOSS  — Budget vs Actual Cost
     *  ------------------------------------------------------------------ */
    protected function buildProfitLoss(?string $from, ?string $to)
    {
        $currency = $this->currency();

        $rows = Site::withTrashed()->orderBy('name')->get()->map(function ($site) use ($from, $to) {
            $bills = bill::where('site_id', $site->id)
                ->when($from, fn($q) => $q->whereDate('bill_date', '>=', $from))
                ->when($to, fn($q) => $q->whereDate('bill_date', '<=', $to))
                ->sum('total_amount');

            $expenses = other_expense::where('site_id', $site->id)
                ->when($from, fn($q) => $q->whereDate('expense_date', '>=', $from))
                ->when($to, fn($q) => $q->whereDate('expense_date', '<=', $to))
                ->sum('amount');

            $actual = round((float) $bills + (float) $expenses, 2);
            $budget = round((float) $site->total_budget, 2);
            $result = $budget - $actual; // + profit / - loss
            $utilization = $budget > 0 ? round(($actual / $budget) * 100, 2) : 0;

            return (object) [
                'site' => $site,
                'budget' => $budget,
                'bills' => round((float) $bills, 2),
                'expenses' => round((float) $expenses, 2),
                'actual' => $actual,
                'result' => round($result, 2),
                'status' => $result >= 0 ? 'profit' : 'loss',
                'utilization' => $utilization,
            ];
        });

        $totals = (object) [
            'budget' => round($rows->sum('budget'), 2),
            'actual' => round($rows->sum('actual'), 2),
            'result' => round($rows->sum('result'), 2),
        ];

        return (object) compact('currency', 'rows', 'totals', 'from', 'to');
    }

    public function profitLoss(Request $request)
    {
        $data = $this->buildProfitLoss($request->get('from'), $request->get('to'));
        return view('backend.reports.profit_loss', (array) $data + ['print' => false]);
    }

    /* ------------------------------------------------------------------ *
     *  D. BANK & CASH STATEMENT  — with internal transfers
     *  ------------------------------------------------------------------ */
    protected function buildBankStatement(int $accountId, ?string $from, ?string $to)
    {
        $currency = $this->currency();
        $account = BankAccount::withTrashed()->findOrFail($accountId);

        // Funds received into this account (Credit IN)
        $funds = \App\Models\CompanyFund::where('bank_account_id', $account->id)
            ->when($from, fn($q) => $q->whereDate('received_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('received_date', '<=', $to))
            ->get(['id', 'amount', 'received_date', 'ref_no'])
            ->map(fn($f) => (object) [
                'sort' => $f->received_date . ' 00:00:00' . str_pad((string) $f->id, 6, '0', STR_PAD_LEFT),
                'date' => $f->received_date ? $f->received_date->toDateString() : '—',
                'description' => 'Fund Received',
                'in' => (float) $f->amount,
                'out' => 0,
                'ref' => $f->ref_no ?: '#F' . $f->id,
            ]);

        // Transfer IN (Credit)
        $inTransfers = InternalTransfer::where('to_account_id', $account->id)
            ->when($from, fn($q) => $q->whereDate('transfer_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('transfer_date', '<=', $to))
            ->get(['id', 'amount', 'transfer_date', 'notes'])
            ->map(fn($t) => (object) [
                'sort' => $t->transfer_date . ' 00:00:00' . str_pad((string) $t->id, 6, '0', STR_PAD_LEFT),
                'date' => $t->transfer_date ? $t->transfer_date->toDateString() : '—',
                'description' => $t->notes ?: 'Internal Transfer In',
                'in' => (float) $t->amount,
                'out' => 0,
                'ref' => 'TR' . $t->id,
            ]);

        // Transfer OUT (Debit)
        $outTransfers = InternalTransfer::where('from_account_id', $account->id)
            ->when($from, fn($q) => $q->whereDate('transfer_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('transfer_date', '<=', $to))
            ->get(['id', 'amount', 'transfer_date', 'notes'])
            ->map(fn($t) => (object) [
                'sort' => $t->transfer_date . ' 00:00:00' . str_pad((string) $t->id, 6, '0', STR_PAD_LEFT),
                'date' => $t->transfer_date ? $t->transfer_date->toDateString() : '—',
                'description' => $t->notes ?: 'Internal Transfer Out',
                'in' => 0,
                'out' => (float) $t->amount,
                'ref' => 'TR' . $t->id,
            ]);

        // Payments (Debit OUT)
        $payments = payment::where('bank_account_id', $account->id)
            ->when($from, fn($q) => $q->whereDate('payment_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('payment_date', '<=', $to))
            ->get(['id', 'payment_no', 'amount', 'payment_date', 'notes'])
            ->map(fn($p) => (object) [
                'sort' => $p->payment_date . ' 00:00:00' . str_pad((string) $p->id, 6, '0', STR_PAD_LEFT),
                'date' => $p->payment_date ? $p->payment_date->toDateString() : '—',
                'description' => $p->notes ?: 'Bill Payment',
                'in' => 0,
                'out' => (float) $p->amount,
                'ref' => $p->payment_no ?: '#P' . $p->id,
            ]);

        // Other expenses (Debit OUT)
        $expenses = other_expense::where('bank_account_id', $account->id)
            ->when($from, fn($q) => $q->whereDate('expense_date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('expense_date', '<=', $to))
            ->get(['id', 'category', 'amount', 'expense_date', 'description'])
            ->map(fn($e) => (object) [
                'sort' => $e->expense_date . ' 00:00:00' . str_pad((string) $e->id, 6, '0', STR_PAD_LEFT),
                'date' => $e->expense_date ? $e->expense_date->toDateString() : '—',
                'description' => $e->description ?: ($e->category ?: 'Other Expense'),
                'in' => 0,
                'out' => (float) $e->amount,
                'ref' => '#E' . $e->id,
            ]);

        $rows = $funds->concat($inTransfers)->concat($outTransfers)->concat($payments)->concat($expenses)
            ->sortBy('sort')->values();

        // Running balance starting from the account's opening balance
        $balance = (float) $account->opening_balance;
        $rows->transform(function ($r) use (&$balance) {
            $balance += (float) $r->in - (float) $r->out;
            $r->balance = round($balance, 2);
            return $r;
        });

        $totals = (object) [
            'in' => round($rows->sum('in'), 2),
            'out' => round($rows->sum('out'), 2),
            'closing' => round($balance, 2),
            'opening' => round((float) $account->opening_balance, 2),
        ];

        return (object) compact('currency', 'account', 'rows', 'totals', 'from', 'to');
    }

    public function bankStatement(Request $request, $id)
    {
        $data = $this->buildBankStatement((int) $id, $request->get('from'), $request->get('to'));
        return view('backend.reports.bank_statement', (array) $data + ['print' => false]);
    }

    /* ------------------------------------------------------------------ *
     *  E. MACHINERY HOURLY REPORT
     *  ------------------------------------------------------------------ */
    protected function buildMachineryReport(?int $siteId, ?string $from, ?string $to)
    {
        $currency = $this->currency();

        $machines = machinery::with('logs')->orderBy('name')->get()->map(function ($m) use ($siteId, $from, $to) {
            $logs = $m->logs()
                ->when($siteId, fn($q) => $q->where('site_id', $siteId))
                ->when($from, fn($q) => $q->whereDate('work_date', '>=', $from))
                ->when($to, fn($q) => $q->whereDate('work_date', '<=', $to))
                ->get();

            $bySite = $logs->groupBy('site_id')->map(function ($group, $siteId) use ($currency) {
                return (object) [
                    'site' => optional($group->first()->site)->name ?? '—',
                    'hours' => round((float) $group->sum('total_hours'), 2),
                    'amount' => round((float) $group->sum('total_amount'), 2),
                ];
            })->values();

            return (object) [
                'name' => $m->name,
                'owner' => $m->owner_name,
                'vehicle' => $m->vechile_no,
                'rate' => (float) $m->hourly_rate,
                'hours' => round((float) $logs->sum('total_hours'), 2),
                'amount' => round((float) $logs->sum('total_amount'), 2),
                'count' => $logs->count(),
                'bySite' => $bySite,
            ];
        });

        $totals = (object) [
            'hours' => round($machines->sum('hours'), 2),
            'amount' => round($machines->sum('amount'), 2),
        ];

        return (object) compact('currency', 'machines', 'totals', 'from', 'to', 'siteId');
    }

    public function machineryReport(Request $request)
    {
        $data = $this->buildMachineryReport($request->get('site_id') ? (int) $request->get('site_id') : null, $request->get('from'), $request->get('to'));
        return view('backend.reports.machinery', (array) $data + ['print' => false]);
    }

    /* ------------------------------------------------------------------ *
     *  EXPORT — PDF (DomPDF) & EXCEL (Laravel-Excel)
     *  ------------------------------------------------------------------ */
    public function export(Request $request, $type, $target)
    {
        $target = e($target);
        $id = (int) ($request->get('id') ?? 0);

        // Resolve the report data using the same builders
        switch ($type) {
            case 'site-ledger':
                $data = $this->buildSiteLedger($id, $request->get('from'), $request->get('to'));
                $view = 'backend.reports.site_ledger';
                $filename = 'site_ledger_' . $data->site->id;
                break;
            case 'party-statement':
                $data = $this->buildPartyStatement($id, $request->get('from'), $request->get('to'));
                $view = 'backend.reports.party_statement';
                $filename = 'party_statement_' . $data->party->id;
                break;
            case 'profit-loss':
                $data = $this->buildProfitLoss($request->get('from'), $request->get('to'));
                $view = 'backend.reports.profit_loss';
                $filename = 'profit_loss';
                break;
            case 'bank-statement':
                $data = $this->buildBankStatement($id, $request->get('from'), $request->get('to'));
                $view = 'backend.reports.bank_statement';
                $filename = 'bank_statement_' . $data->account->id;
                break;
            case 'machinery':
                $data = $this->buildMachineryReport($request->get('site_id') ? (int) $request->get('site_id') : null, $request->get('from'), $request->get('to'));
                $view = 'backend.reports.machinery';
                $filename = 'machinery_report';
                break;
            default:
                abort(404);
        }

        $vars = (array) $data + ['print' => true];

        if ($target === 'pdf') {
            $pdf = Pdf::loadView($view, $vars)->setPaper('a4', 'landscape');
            return $pdf->download($filename . '_' . date('Y-m-d') . '.pdf');
        }

        if ($target === 'excel') {
            [$headings, $rows] = $this->dataForSpreadsheet($type, $data);
            return Excel::download(new ReportExport($headings, $rows), $filename . '_' . date('Y-m-d') . '.xlsx');
        }

        abort(404);
    }

    protected function dataForSpreadsheet(string $type, $data): array
    {
        $currency = $this->currency();

        if ($type === 'site-ledger') {
            $headings = ['Date', 'Description', 'Category', 'Cash In (' . $currency . ')', 'Cash Out (' . $currency . ')', 'Balance'];
            $rows = $data->transactions->map(fn($t) => [
                $t->date, $t->description, $t->category,
                number_format($t->in, 2), number_format($t->out, 2), number_format($t->balance, 2),
            ])->all();
            return [$headings, $rows];
        }

        if ($type === 'party-statement') {
            $headings = ['Type', 'Date', 'Reference', 'Site', 'Amount (' . $currency . ')'];
            $rows = [];
            foreach ($data->bills as $b) {
                $rows[] = ['Bill', $b->date, $b->no, $b->site, number_format($b->total, 2)];
            }
            foreach ($data->payments as $p) {
                $rows[] = ['Payment', $p->date, $p->no, '', number_format($p->amount, 2)];
            }
            return [$headings, $rows];
        }

        if ($type === 'profit-loss') {
            $headings = ['Site', 'Budget/Quotation', 'Bills', 'Other Expenses', 'Actual Cost', 'Profit / Loss', 'Utilization %'];
            $rows = $data->rows->map(fn($r) => [
                $r->site->name,
                number_format($r->budget, 2),
                number_format($r->bills, 2),
                number_format($r->expenses, 2),
                number_format($r->actual, 2),
                number_format($r->result, 2) . ' (' . ucfirst($r->status) . ')',
                number_format($r->utilization, 2) . '%',
            ])->all();
            return [$headings, $rows];
        }

        if ($type === 'bank-statement') {
            $headings = ['Date', 'Description', 'Reference', 'Money In (' . $currency . ')', 'Money Out (' . $currency . ')', 'Balance'];
            $rows = $data->rows->map(fn($r) => [
                $r->date, $r->description, $r->ref,
                number_format($r->in, 2), number_format($r->out, 2), number_format($r->balance, 2),
            ])->all();
            return [$headings, $rows];
        }

        // machinery
        $headings = ['Machine', 'Owner', 'Vehicle No', 'Rate (' . $currency . ')', 'Total Hours', 'Total Cost (' . $currency . ')'];
        $rows = $data->machines->map(fn($m) => [
            $m->name, $m->owner, $m->vehicle, number_format($m->rate, 2), number_format($m->hours, 2), number_format($m->amount, 2),
        ])->all();

        return [$headings, $rows];
    }
}
