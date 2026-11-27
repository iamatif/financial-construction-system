<?php

namespace App\Providers;

use App\Models\activity_log;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') && parse_url(config('app.url'), PHP_URL_SCHEME) === 'https') {
            URL::forceScheme('https');
        }

        Paginator::defaultView('pagination::sneat');
        Paginator::defaultSimpleView('pagination::sneat');

        View::composer('backend.partials.navbar', function ($view) {
            $unreadNotifications = Auth::check()
                ? activity_log::where('is_read', false)->orderByDesc('created_at')->take(8)->get()
                : collect();

            $unreadCount = Auth::check()
                ? activity_log::where('is_read', false)->count()
                : 0;

            $view->with('unreadNotifications', $unreadNotifications)
                 ->with('unreadCount', $unreadCount);

            if (Auth::check()) {
                // Aggregate all navbar snapshots in one go; refreshed at most
                // every 5 minutes, so a single cache read serves all requests.
                $nav = Cache::remember('nav.widgets', 300, function () {
                    $funds = (float) DB::table('company_funds')->whereNull('deleted_at')->sum('amount');
                    $bank = (float) DB::table('bank_accounts')->whereNull('deleted_at')->where('type', 'bank')->sum('current_balance');
                    $cash = (float) DB::table('bank_accounts')->whereNull('deleted_at')->where('type', 'cash')->sum('current_balance');
                    $outstanding = (float) DB::table('bills')->whereNull('deleted_at')->sum('balance_amount');

                    $activeSites = DB::table('sites')->whereNull('deleted_at')->where('status', 'active')->get(['id', 'name', 'location', 'total_budget']);

                    // Per-site spend in two grouped hits — no N+1 loop queries.
                    $spentBySite = DB::table('bills')->whereNull('deleted_at')
                        ->select('site_id', DB::raw('SUM(paid_amount) as total'))->groupBy('site_id')
                        ->pluck('total', 'site_id')->map(fn ($v) => (float) $v);
                    $expenseBySite = DB::table('other_expenses')->whereNull('deleted_at')
                        ->select('site_id', DB::raw('SUM(amount) as total'))->groupBy('site_id')
                        ->pluck('total', 'site_id')->map(fn ($v) => (float) $v);

                    $overBudgetSites = $activeSites->filter(function ($site) use ($spentBySite, $expenseBySite) {
                        $budget = (float) $site->total_budget;
                        if ($budget <= 0) return false;
                        $spent = ($spentBySite[$site->id] ?? 0) + ($expenseBySite[$site->id] ?? 0);
                        return $spent > $budget;
                    })->take(4)->values()->map(fn ($site) => (array) $site)->all();

                    $alertBills = DB::table('bills')->whereNull('deleted_at')->where('balance_amount', '>', 0)
                        ->orderByDesc('balance_amount')->take(4)->get(['id', 'bill_no', 'balance_amount', 'bill_date'])
                        ->map(fn ($bill) => (array) $bill)->all();

                    $alertContractors = DB::table('parties')->whereNull('deleted_at')
                        ->where('type', 'contractor')->where('current_outstanding', '>', 0)
                        ->orderByDesc('current_outstanding')->take(4)->get(['id', 'name', 'current_outstanding'])
                        ->map(fn ($party) => (array) $party)->all();

                    return [
                        'funds' => $funds,
                        'bank' => $bank,
                        'cash' => $cash,
                        'outstanding' => $outstanding,
                        'activeSites' => $activeSites->take(8)->values()->map(fn ($site) => (array) $site)->all(),
                        'overBudgetSites' => $overBudgetSites,
                        'alertBills' => $alertBills,
                        'alertContractors' => $alertContractors,
                        'alertCount' => count($alertBills) + count($overBudgetSites) + count($alertContractors),
                    ];
                });

                $view->with('navFinance', collect($nav)->only(['funds', 'bank', 'cash', 'outstanding'])->toArray());
                $view->with('navCurrency', AppSetting::get('currency', 'Rs'));
                $view->with('navActiveSites', $nav['activeSites']);
                $view->with('navAlerts', [
                    'bills' => $nav['alertBills'],
                    'overBudgetSites' => $nav['overBudgetSites'],
                    'contractors' => $nav['alertContractors'],
                    'count' => $nav['alertCount'],
                ]);
            }
        });

        View::composer('backend.layouts.master', function ($view) {
            $appSettings = AppSetting::pluck('value', 'key')->toArray();
            $view->with('appSettings', $appSettings);
        });

        View::composer('backend.auth.*', function ($view) {
            $appSettings = AppSetting::pluck('value', 'key')->toArray();
            $view->with('appSettings', $appSettings);
        });
    }
}

