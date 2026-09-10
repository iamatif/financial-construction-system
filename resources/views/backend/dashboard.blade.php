@extends('backend.layouts.master')

@section('title', 'Dashboard')

@section('scripts')
<script>
    const COLORS = {
        primary: '#696cff', success: '#71dd37', danger: '#ff3e1d',
        warning: '#ffab00', info: '#03c3ec', secondary: '#8592a3'
    };
    const fmt = v => Number(v).toLocaleString('en-US', { maximumFractionDigits: 2 });

    const isDark = () => (document.documentElement.getAttribute('data-bs-theme') || 'light') === 'dark';
    const baseOpts = () => ({
        theme: { mode: isDark() ? 'dark' : 'light' },
        foreColor: isDark() ? '#d3dae6' : '#697a8d',
        tooltip: { theme: isDark() ? 'dark' : 'light' }
    });

    const WIDGETS = {
        'quick-overview': 'Quick Overview',
        'key-stats': 'Key Statistics',
        'quick-actions': 'Quick Actions',
        'chart-trend': 'Bills vs Payments Trend',
        'chart-funds': 'Funds by Source',
        'chart-split': 'Account Balance Split',
        'chart-category': 'Bills by Work Category',
        'site-progress': 'Active Sites Progress',
        'top-contractors': 'Top Contractors',
        'recent-activity': 'Recent Activity',
        'financial-health': 'Financial Health'
    };

    const widgetPrefs = () => { try { return JSON.parse(localStorage.getItem('dashWidgets') || '{}'); } catch (e) { return {}; } };
    const saveWidgetPrefs = p => { try { localStorage.setItem('dashWidgets', JSON.stringify(p)); } catch (e) {} };

    let chartInstances = [];

    function makeChart(selector, cfg) {
        const el = document.querySelector(selector);
        const ch = new ApexCharts(el, cfg);
        ch.render();
        return ch;
    }

    function renderCharts() {
        const t = baseOpts();
        chartInstances.forEach(c => { try { if (c.destroy) c.destroy(); } catch (e) {} });
        chartInstances = [];

        chartInstances.push(makeChart('#chartTrend', {
            ...t,
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            series: [
                { name: 'Bills', data: @json($monthlyBills) },
                { name: 'Payments', data: @json($monthlyPaid) }
            ],
            colors: [COLORS.primary, COLORS.success],
            labels: @json($monthLabels),
            plotOptions: { bar: { columnWidth: '45%' } },
            dataLabels: { enabled: false },
            legend: { position: 'top' }
        }));

        chartInstances.push(makeChart('#chartFunds', {
            ...t,
            chart: { type: 'donut', height: 300 },
            labels: @json(array_keys($fundByType)),
            series: @json(array_values($fundByType)),
            colors: [COLORS.primary, COLORS.success, COLORS.warning, COLORS.info],
            legend: { position: 'bottom' },
            tooltip: { y: { formatter: v => fmt(v) } }
        }));

        chartInstances.push(makeChart('#chartSplit', {
            ...t,
            chart: { type: 'donut', height: 300 },
            labels: @json(array_keys($accountSplit)),
            series: @json(array_values($accountSplit)),
            colors: [COLORS.info, COLORS.success, COLORS.warning],
            legend: { position: 'bottom' },
            tooltip: { y: { formatter: v => fmt(v) } }
        }));

        chartInstances.push(makeChart('#chartCategory', {
            ...t,
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            series: [
                { name: 'Total', data: @json(array_column($billsByCategory, 'total')) },
                { name: 'Paid', data: @json(array_column($billsByCategory, 'paid')) }
            ],
            labels: @json(array_column($billsByCategory, 'work_catgeory')),
            colors: [COLORS.primary, COLORS.success],
            dataLabels: { enabled: false },
            legend: { position: 'top' }
        }));
    }

    function buildWidgetChecklist() {
        const menu = document.getElementById('widgetChecklist');
        if (!menu) return;
        const prefs = widgetPrefs();
        menu.innerHTML = '';
        Object.entries(WIDGETS).forEach(([key, label]) => {
            const id = 'wg-' + key;
            const div = document.createElement('div');
            div.className = 'form-check mb-1';
            div.innerHTML = '<input class="form-check-input widget-toggle" type="checkbox" value="' + key + '" id="' + id + '" ' + (prefs[key] === false ? '' : 'checked') + '>' +
                '<label class="form-check-label small" for="' + id + '">' + label + '</label>';
            menu.appendChild(div);
        });
    }

    function setWidgetVisibility(key, visible) {
        const prefs = widgetPrefs();
        prefs[key] = visible;
        saveWidgetPrefs(prefs);
        const el = document.querySelector('[data-widget="' + key + '"]');
        if (el) el.style.display = visible ? '' : 'none';
        buildWidgetChecklist();
        if (key.indexOf('chart-') === 0) renderCharts();
    }

    function applyWidgets() {
        const prefs = widgetPrefs();
        Object.keys(WIDGETS).forEach(key => {
            const el = document.querySelector('[data-widget="' + key + '"]');
            if (el) el.style.display = prefs[key] === false ? 'none' : '';
        });
        buildWidgetChecklist();
    }

    document.addEventListener('click', function (e) {
        const eye = e.target.closest('.widget-eye');
        if (eye) {
            e.preventDefault();
            setWidgetVisibility(eye.dataset.widget, false);
            return;
        }
        const toggle = e.target.closest('.widget-toggle');
        if (toggle) {
            setWidgetVisibility(toggle.value, toggle.checked);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyWidgets();
        renderCharts();
        $('[data-bs-toggle="tooltip"]').tooltip();
    });

    let lastTheme = isDark();
    new MutationObserver(function () {
        const now = isDark();
        if (now !== lastTheme) {
            lastTheme = now;
            ['chartTrend', 'chartFunds', 'chartSplit', 'chartCategory'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = '';
            });
            renderCharts();
        }
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
</script>
@endsection

@section('content')

{{-- QUICK OVERVIEW --}}
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Dashboard Customization</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="icon-base ti tabler-settings me-1"></i>Show / Hide Widgets
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-3" style="width:240px;">
                        <h6 class="dropdown-header px-0">Toggle Dashboard Sections</h6>
                        <div id="widgetChecklist"></div>
                        <hr class="dropdown-divider">
                        <small class="text-muted d-block px-0">Your choices are saved in this browser.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4" data-widget="quick-overview">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Quick Overview</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this section" data-widget="quick-overview">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="row text-center g-4">
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="border rounded p-3 h-100">
                            <i class="icon-base ti tabler-building mb-1 fs-2 text-primary d-block"></i>
                            <h5 class="mb-0">{{ $stats['active_sites'] }} / {{ $stats['sites'] }}</h5>
                            <small class="text-muted">Active Sites</small>
                            <div class="mt-1"><span class="fw-semibold text-primary small">{{ number_format($stats['site_budget'], 0) }}</span><br><small class="text-muted">Total Budget</small></div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="border rounded p-3 h-100">
                            <i class="icon-base ti tabler-users mb-1 fs-2 text-info d-block"></i>
                            <h5 class="mb-0">{{ $stats['contractors'] }}</h5>
                            <small class="text-muted">Contractors</small>
                            <div class="mt-1"><span class="fw-semibold text-info small">{{ number_format($stats['total_outstanding'], 0) }}</span><br><small class="text-muted">Total UDHAAR</small></div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="border rounded p-3 h-100">
                            <i class="icon-base ti tabler-shopping-bag mb-1 fs-2 text-success d-block"></i>
                            <h5 class="mb-0">{{ $stats['vendors'] }}</h5>
                            <small class="text-muted">Vendors</small>
                            <div class="mt-1"><span class="fw-semibold text-success small">{{ number_format($stats['total_payments'], 0) }}</span><br><small class="text-muted">Total Payments</small></div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="border rounded p-3 h-100">
                            <i class="icon-base ti tabler-user mb-1 fs-2 text-warning d-block"></i>
                            <h5 class="mb-0">{{ $stats['employees'] }}</h5>
                            <small class="text-muted">Employees</small>
                            <div class="mt-1"><span class="fw-semibold text-warning small">{{ number_format($stats['other_expenses'], 0) }}</span><br><small class="text-muted">Misc Expenses</small></div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="border rounded p-3 h-100">
                            <i class="icon-base ti tabler-engine mb-1 fs-2 text-danger d-block"></i>
                            <h5 class="mb-0">{{ $stats['machineries'] }}</h5>
                            <small class="text-muted">Machineries</small>
                            <div class="mt-1"><span class="fw-semibold text-danger small">{{ number_format($stats['total_bills'], 0) }}</span><br><small class="text-muted">Total Bills</small></div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="border rounded p-3 h-100">
                            <i class="icon-base ti tabler-building-bank mb-1 fs-2 text-secondary d-block"></i>
                            <h5 class="mb-0">{{ $stats['accounts'] }}</h5>
                            <small class="text-muted">Bank/Cash Accounts</small>
                            <div class="mt-1"><span class="fw-semibold text-secondary small">{{ number_format($stats['total_funds'], 0) }}</span><br><small class="text-muted">Total Funds</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TOP STAT CARDS --}}
<div class="row g-4 mb-4" data-widget="key-stats">
    <div class="col-12">
        <div class="d-flex justify-content-end mb-2">
            <a href="#" class="widget-eye text-muted" title="Hide statistics" data-widget="key-stats">
                <i class="icon-base ti tabler-eye-off fs-5"></i>
            </a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-primary me-3 p-2">
                    <i class="icon-base ti tabler-wallet fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['total_funds'], 2) }}</h5>
                    <small class="text-muted">Total Company Funds</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-info me-3 p-2">
                    <i class="icon-base ti tabler-building-bank fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['bank_balance'], 2) }}</h5>
                    <small class="text-muted">Bank Accounts</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-success me-3 p-2">
                    <i class="icon-base ti tabler-cash fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['cash_balance'], 2) }}</h5>
                    <small class="text-muted">Cash in Hand</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-warning me-3 p-2">
                    <i class="icon-base ti tabler-alert-triangle fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['total_outstanding'], 2) }}</h5>
                    <small class="text-muted">Outstanding Bills</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4" data-widget="key-stats">
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-danger me-3 p-2">
                    <i class="icon-base ti tabler-receipt-2 fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['total_bills'], 2) }}</h5>
                    <small class="text-muted">Total Bills</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-secondary me-3 p-2">
                    <i class="icon-base ti tabler-cash-banknote fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['total_payments'], 2) }}</h5>
                    <small class="text-muted">Total Payments Made</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-info me-3 p-2">
                    <i class="icon-base ti tabler-report-money fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['other_expenses'], 2) }}</h5>
                    <small class="text-muted">Other / Misc Expenses</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-primary me-3 p-2">
                    <i class="icon-base ti tabler-layers-difference fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ number_format($stats['site_budget'], 2) }}</h5>
                    <small class="text-muted">Total Site Budget</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- QUICK LINKS --}}
<div class="card mb-4" data-widget="quick-actions">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="card-title mb-0">Quick Actions</h5>
        <a href="#" class="widget-eye text-muted" title="Hide this section" data-widget="quick-actions">
            <i class="icon-base ti tabler-eye-off fs-5"></i>
        </a>
    </div>
    <div class="card-body py-3">
        <div class="row g-2 align-items-center text-center">
            <div class="col-4 col-sm">
                <a href="{{ route('company_funds.create') }}" class="text-decoration-none d-block py-1">
                    <small class="d-block mb-1 fw-semibold text-body">Add Fund</small>
                    <i class="icon-base ti tabler-wallet text-primary fs-3"></i>
                </a>
            </div>
            <div class="col-4 col-sm">
                <a href="{{ route('payments.create') }}" class="text-decoration-none d-block py-1">
                    <small class="d-block mb-1 fw-semibold text-body">Record Payment</small>
                    <i class="icon-base ti tabler-cash text-success fs-3"></i>
                </a>
            </div>
            <div class="col-4 col-sm">
                <a href="{{ route('machinery_logs.create') }}" class="text-decoration-none d-block py-1">
                    <small class="d-block mb-1 fw-semibold text-body">Daily Machine Log</small>
                    <i class="icon-base ti tabler-engine text-info fs-3"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- CHARTS ROW 1 --}}
<div class="row g-4 mb-4">
    <div class="col-xl-8 col-md-12">
        <div class="card" data-widget="chart-trend">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Bills vs Payments Trend (Last 6 Months)</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this chart" data-widget="chart-trend">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                <div id="chartTrend"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card" data-widget="chart-funds">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Funds by Source</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this chart" data-widget="chart-funds">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                <div id="chartFunds"></div>
            </div>
        </div>
    </div>
</div>

{{-- CHARTS ROW 2 --}}
<div class="row g-4 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card" data-widget="chart-split">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Account Balance Split</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this chart" data-widget="chart-split">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                <div id="chartSplit"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-8 col-md-12">
        <div class="card" data-widget="chart-category">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Bills by Work Category</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this chart" data-widget="chart-category">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                <div id="chartCategory"></div>
            </div>
        </div>
    </div>
</div>

{{-- OPERATIONS VIEW + RECENT ACTIVITY --}}
<div class="row g-4 mb-4">
    {{-- ACTIVE SITES PROGRESS --}}
    <div class="col-xl-6 col-lg-6">
        <div class="card h-100" data-widget="site-progress">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Active Sites Progress</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this section" data-widget="site-progress">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                @forelse($siteProgress as $sp)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <a href="{{ route('sites.show', $sp->id) }}" class="fw-semibold small text-decoration-none">{{ $sp->name }}</a>
                        <span class="small text-muted">{{ number_format($sp->spent,0) }} / {{ number_format($sp->budget,0) }} ({{ $sp->raw_pct }}%)</span>
                    </div>
                    <div class="progress" style="height:10px">
                        <div class="progress-bar bg-{{ $sp->color }}" role="progressbar" style="width: {{ $sp->pct }}%"></div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">No active sites with a budget yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TOP 5 CONTRACTORS BY OUTSTANDING --}}
    <div class="col-xl-6 col-lg-6">
        <div class="card h-100" data-widget="top-contractors">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Top 5 Contractors — Highest UDHAAR</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this section" data-widget="top-contractors">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>#</th><th>Contractor</th><th class="text-end">Outstanding</th></tr>
                    </thead>
                    <tbody>
                        @forelse($topContractors as $i => $c)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="avatar-initial rounded bg-label-danger me-2">{{ strtoupper(substr($c->name,0,1)) }}</span>
                                    <a href="{{ route('parties.show', $c->id) }}" class="text-decoration-none">{{ $c->name }}</a>
                                </div>
                            </td>
                            <td class="text-end">
                                @if($c->current_outstanding > 0)
                                    <span class="badge bg-label-danger">{{ number_format($c->current_outstanding, 2) }}</span>
                                @else
                                    <span class="badge bg-label-success">{{ number_format($c->current_outstanding, 2) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No contractors with outstanding balances.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- RECENT ACTIVITY --}}
    <div class="col-xl-7">
        <div class="card h-100" data-widget="recent-activity">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Recent Activity</h5>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('logs.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
                    <a href="#" class="widget-eye text-muted" title="Hide this section" data-widget="recent-activity">
                        <i class="icon-base ti tabler-eye-off fs-5"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    @forelse($recentActivity as $a)
                    <li class="d-flex align-items-start mb-3">
                        <span class="avatar-initial rounded bg-label-{{ match($a->action){'created'=>'success','updated'=>'info','deleted'=>'danger',default=>'secondary'} }} me-2 flex-shrink-0">
                            <i class="icon-base ti {{ match($a->action){'created'=>'tabler-plus','updated'=>'tabler-edit','deleted'=>'tabler-trash',default=>'tabler-dots'} }}"></i>
                        </span>
                        <div>
                            <div class="small">
                                <span class="fw-semibold">{{ $a->user->name ?? 'System' }}</span>
                                <span class="text-muted">{{ $a->action }}</span>
                                <span class="fw-semibold">{{ \Illuminate\Support\Str::title(str_replace('_',' ',$a->model_name)) }}</span>
                                <span class="text-muted">#{{ $a->model_id }}</span>
                            </div>
                            <small class="text-muted">{{ $a->created_at->diffForHumans() }}</small>
                        </div>
                    </li>
                    @empty
                    <li class="text-center text-muted py-4">No activity yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- SYSTEM HEALTH MINI --}}
    <div class="col-xl-5">
        <div class="card h-100" data-widget="financial-health">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Financial Health</h5>
                <a href="#" class="widget-eye text-muted" title="Hide this section" data-widget="financial-health">
                    <i class="icon-base ti tabler-eye-off fs-5"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="text-muted small">Company Funds Received</span>
                    <span class="fw-semibold">{{ number_format($stats['total_funds'], 2) }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="text-muted small">Market UDHAAR (Outstanding)</span>
                    <span class="fw-semibold text-danger">{{ number_format($stats['total_outstanding'], 2) }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <span class="text-muted small">Cash in Hand</span>
                    <span class="fw-semibold text-success">{{ number_format($stats['cash_balance'], 2) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Bank Balance</span>
                    <span class="fw-semibold text-primary">{{ number_format($stats['bank_balance'], 2) }}</span>
                </div>
                <div class="alert alert-info d-flex align-items-center mt-3 mb-0">
                    <i class="icon-base ti tabler-database me-2"></i>
                    <small>Widgets refresh automatically on every entry.</small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
