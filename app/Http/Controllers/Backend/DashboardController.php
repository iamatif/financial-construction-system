<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use App\Models\Party;
use App\Models\Site;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController
{
    public function getdashboard()
    {
        // Cache the heavy aggregation; refreshed automatically when any financial
        // record is logged (see LogsActivity trait), and at most every 5 minutes.
        // NOTE: only plain arrays/scalars are cached — caching Eloquent models or
        // Collections here would break unserialize ("incomplete object").
        $cached = Cache::remember('dashboard.widgets', 300, function () {
            return $this->aggregate();
        });

        // Model-backed lists are cheap to query — build them fresh on every request
        // so we never serialize model instances into the cache.
        $siteProgress = $this->activeSiteProgress();
        $topContractors = Party::where('type', 'contractor')
            ->where('status', true)
            ->orderByDesc('current_outstanding')
            ->take(5)
            ->get(['id', 'name', 'current_outstanding']);

        $recentActivity = activity_log::with('user')->latest()->take(10)->get();

        return view('backend.dashboard', array_merge($cached, compact('siteProgress', 'topContractors', 'recentActivity')));
    }

    protected function aggregate(): array
    {
        $stats = [
            'total_funds' => (float) DB::table('company_funds')->whereNull('deleted_at')->sum('amount'),
            'bank_balance' => (float) DB::table('bank_accounts')->whereNull('deleted_at')->where('type', 'bank')->sum('current_balance'),
            'cash_balance' => (float) DB::table('bank_accounts')->whereNull('deleted_at')->where('type', 'cash')->sum('current_balance'),
            'total_bills' => (float) DB::table('bills')->whereNull('deleted_at')->sum('total_amount'),
            'total_paid' => (float) DB::table('bills')->whereNull('deleted_at')->sum('paid_amount'),
            'total_outstanding' => (float) DB::table('bills')->whereNull('deleted_at')->sum('balance_amount'),
            'total_payments' => (float) DB::table('payments')->whereNull('deleted_at')->sum('amount'),
            'other_expenses' => (float) DB::table('other_expenses')->whereNull('deleted_at')->sum('amount'),
            'sites' => DB::table('sites')->whereNull('deleted_at')->count(),
            'active_sites' => DB::table('sites')->whereNull('deleted_at')->where('status', 'active')->count(),
            'contractors' => DB::table('parties')->whereNull('deleted_at')->where('type', 'contractor')->count(),
            'vendors' => DB::table('parties')->whereNull('deleted_at')->where('type', 'vendor')->count(),
            'employees' => DB::table('parties')->whereNull('deleted_at')->where('type', 'employee')->count(),
            'machineries' => DB::table('machineries')->count(),
            'categories' => DB::table('work_categories')->whereNull('deleted_at')->count(),
            'accounts' => DB::table('bank_accounts')->whereNull('deleted_at')->count(),
            'site_budget' => (float) DB::table('sites')->whereNull('deleted_at')->sum('total_budget'),
            'funds_allocated' => (float) DB::table('fund_allocations')->whereNull('deleted_at')->sum('amount'),
        ];

        $fundByType = DB::table('company_funds')
            ->whereNull('deleted_at')
            ->select('payment_method', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->pluck('total', 'payment_method')
            ->toArray();

        $accountSplit = DB::table('bank_accounts')
            ->whereNull('deleted_at')
            ->select('type', DB::raw('SUM(current_balance) as total'))
            ->groupBy('type')
            ->get()
            ->pluck('total', 'type')
            ->toArray();

        $billsByCategory = DB::table('bills')
            ->whereNull('bills.deleted_at')
            ->leftJoin('work_categories', 'bills.work_category_id', '=', 'work_categories.id')
            ->select('work_categories.name as work_catgeory', DB::raw('SUM(bills.total_amount) as total'), DB::raw('SUM(bills.paid_amount) as paid'))
            ->groupBy('work_categories.id', 'work_categories.name')
            ->get()
            ->map(fn ($r) => [
                'work_catgeory' => $r->work_catgeory,
                'total' => (float) $r->total,
                'paid' => (float) $r->paid,
            ])
            ->values()
            ->toArray();

        // Monthly bill & payment trend (last 6 months)
        $currentMonth = now()->toImmutable()->startOfMonth();
        $months = collect(range(5, 0))->map(fn ($i) => $currentMonth->subMonths($i));

        $monthlyBills = $months->map(function ($month) {
            return (float) DB::table('bills')->whereNull('deleted_at')
                ->where('bill_date', '>=', $month->toDateString())
                ->where('bill_date', '<', $month->addMonth()->toDateString())
                ->sum('total_amount');
        })->toArray();

        $monthlyPaid = $months->map(function ($month) {
            return (float) DB::table('payments')->whereNull('deleted_at')
                ->where('payment_date', '>=', $month->toDateString())
                ->where('payment_date', '<', $month->addMonth()->toDateString())
                ->sum('amount');
        })->toArray();

        $monthLabels = $months->map(fn ($month) => $month->format('M y'))->toArray();

        return compact('stats', 'fundByType', 'accountSplit', 'billsByCategory', 'monthLabels', 'monthlyBills', 'monthlyPaid');
    }

    protected function activeSiteProgress(): Collection
    {
        $activeSites = Site::where('status', 'active')->get();

        return $activeSites->map(function ($site) {
            $spent = $site->total_spent;
            $budget = (float) $site->total_budget;
            $pct = $budget > 0 ? round(($spent / $budget) * 100, 1) : 0;

            return (object) [
                'id' => $site->id,
                'name' => $site->name,
                'location' => $site->location,
                'budget' => $budget,
                'spent' => $spent,
                'pct' => min($pct, 100),
                'raw_pct' => $pct,
                'color' => $pct > 100 ? 'danger' : ($pct >= 80 ? 'warning' : 'primary'),
            ];
        })->filter(fn ($s) => $s->budget > 0)->sortByDesc('pct')->take(6)->values();
    }
}
