@extends('backend.layouts.master')

@section('title', 'Reports Center')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();

        $('#sl-form').on('submit', function (e) {
            e.preventDefault();
            var id = $('#sl-site').val();
            if (id) window.location = "{{ route('reports.site-ledger', 'X') }}".replace('X', id);
        });
        $('#ps-form').on('submit', function (e) {
            e.preventDefault();
            var id = $('#ps-party').val();
            if (id) window.location = "{{ route('reports.party-statement', 'X') }}".replace('X', id);
        });
        $('#bs-form').on('submit', function (e) {
            e.preventDefault();
            var id = $('#bs-account').val();
            if (id) window.location = "{{ route('reports.bank-statement', 'X') }}".replace('X', id);
        });
    });
</script>
<style>
    .rc-hero { border-left: 4px solid var(--bs-primary); border-radius: .5rem; }
    .rc-stats .stat-item { text-align: center; padding: .75rem .5rem; border-radius: .5rem; background: rgba(var(--bs-primary-rgb), .04); }
    .rc-stats .stat-item .stat-value { font-size: 1.35rem; font-weight: 700; color: var(--bs-primary); line-height: 1; }
    .rc-stats .stat-item .stat-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .04em; color: var(--bs-secondary-color); margin-top: .25rem; }
    .rc-section-title { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--bs-secondary-color); margin-bottom: .75rem; padding-bottom: .35rem; border-bottom: 1px solid rgba(var(--bs-secondary-color-rgb), .15); }
    .rc-card { border: 1px solid rgba(var(--bs-border-color-rgb), .6); border-radius: .5rem; transition: box-shadow .2s, border-color .2s; position: relative; overflow: hidden; }
    .rc-card:hover { border-color: var(--bs-primary); box-shadow: 0 .25rem .75rem rgba(0,0,0,.08); }
    .rc-card .rc-card-accent { position: absolute; top: 0; left: 0; width: 4px; height: 100%; border-radius: .5rem 0 0 .5rem; }
    .rc-card .card-body { padding-left: 1.25rem; }
    .rc-card .rc-icon { width: 2.25rem; height: 2.25rem; border-radius: .375rem; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
    .rc-card .rc-title { font-size: .9rem; font-weight: 600; margin-bottom: .2rem; }
    .rc-card .rc-desc { font-size: .78rem; color: var(--bs-secondary-color); line-height: 1.45; margin-bottom: .75rem; }
    .rc-card .rc-action { margin-top: auto; }
    .rc-card .rc-action .btn { font-size: .8rem; }
    .rc-card select { font-size: .8rem; }
</style>
@endsection

@section('content')
@php
    $siteCount   = $sites->count();
    $partyCount  = $parties->count();
    $accountCount = $accounts->count();
@endphp

{{-- HERO --}}
<div class="card rc-hero mb-4">
    <div class="card-body py-4">
        <div class="d-flex align-items-start gap-3">
            <div class="rc-icon bg-primary bg-opacity-10 text-primary" style="width:3rem;height:3rem;font-size:1.5rem;">
                <i class="icon-base ti tabler-chart-bar"></i>
            </div>
            <div>
                <h4 class="mb-1 fw-bold">Reports Center</h4>
                <p class="mb-0 text-muted" style="font-size:.85rem;">Instantly view site-wise ledgers, party statements, profit/loss, bank flows and machinery reports.</p>
            </div>
        </div>
    </div>
</div>

{{-- QUICK STATS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="rc-stats">
            <div class="stat-item">
                <div class="stat-value">{{ $siteCount }}</div>
                <div class="stat-label">Active Sites</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rc-stats">
            <div class="stat-item">
                <div class="stat-value">{{ $partyCount }}</div>
                <div class="stat-label">Parties</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rc-stats">
            <div class="stat-item">
                <div class="stat-value">{{ $accountCount }}</div>
                <div class="stat-label">Bank / Cash</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rc-stats">
            <div class="stat-item">
                <div class="stat-value">{{ \App\Models\machinery::count() }}</div>
                <div class="stat-label">Machines</div>
            </div>
        </div>
    </div>
</div>

{{-- SECTION: FINANCIAL --}}
<div class="rc-section-title">Financial Overview</div>
<div class="row g-3 mb-4">

    {{-- Site Ledger --}}
    <div class="col-xl-4 col-md-6">
        <div class="card rc-card h-100">
            <div class="rc-card-accent bg-info"></div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-2">
                    <div class="rc-icon bg-info bg-opacity-10 text-info me-2"><i class="icon-base ti tabler-book-2"></i></div>
                    <div class="rc-title">Site-wise Ledger</div>
                </div>
                <p class="rc-desc">Har rupaya site mein aaya ya gaya — funds, payments, expenses aur running balance.</p>
                <form id="sl-form" class="row g-1 align-items-end rc-action">
                    <div class="col">
                        <select id="sl-site" class="form-select form-select-sm" required>
                            <option value="">Select site…</option>
                            @forelse($sites as $site)
                                <option value="{{ $site->id }}">{{ $site->name }}</option>
                            @empty
                                <option value="" disabled>No active sites</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-info btn-sm"><i class="icon-base ti tabler-arrow-right"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Party Statement --}}
    <div class="col-xl-4 col-md-6">
        <div class="card rc-card h-100">
            <div class="rc-card-accent bg-warning"></div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-2">
                    <div class="rc-icon bg-warning bg-opacity-10 text-warning me-2"><i class="icon-base ti tabler-users"></i></div>
                    <div class="rc-title">Contractor / Vendor Statement</div>
                </div>
                <p class="rc-desc">Bills vs payments — total billed, paid, aur outstanding (Udhaar) kisi bhi party ka.</p>
                <form id="ps-form" class="row g-1 align-items-end rc-action">
                    <div class="col">
                        <select id="ps-party" class="form-select form-select-sm" required>
                            <option value="">Select party…</option>
                            @forelse($parties as $pt)
                                <option value="{{ $pt->id }}">{{ $pt->name }} <small>({{ ucfirst($pt->type) }})</small></option>
                            @empty
                                <option value="" disabled>No active parties</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-warning btn-sm"><i class="icon-base ti tabler-arrow-right"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Profit / Loss --}}
    <div class="col-xl-4 col-md-6">
        <div class="card rc-card h-100">
            <div class="rc-card-accent bg-success"></div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-2">
                    <div class="rc-icon bg-success bg-opacity-10 text-success me-2"><i class="icon-base ti tabler-trending-up"></i></div>
                    <div class="rc-title">Site Profit / Loss</div>
                </div>
                <p class="rc-desc">Quotation (budget) vs actual spend per site — Mafa (profit) ya Nuqsan (loss) foran dekhen.</p>
                <div class="rc-action mt-auto">
                    <a href="{{ route('reports.profit-loss') }}" class="btn btn-success btn-sm w-100"><i class="icon-base ti tabler-external-link me-1"></i>Open Report</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SECTION: ACCOUNTS --}}
<div class="rc-section-title">Accounts & Operations</div>
<div class="row g-3 mb-4">

    {{-- Bank Statement --}}
    <div class="col-xl-4 col-md-6">
        <div class="card rc-card h-100">
            <div class="rc-card-accent bg-danger"></div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-2">
                    <div class="rc-icon bg-danger bg-opacity-10 text-danger me-2"><i class="icon-base ti tabler-building-bank"></i></div>
                    <div class="rc-title">Bank & Cash Statement</div>
                </div>
                <p class="rc-desc">Kisi bhi bank ya cash account ka money flow — deposits, withdrawals aur internal transfers.</p>
                <form id="bs-form" class="row g-1 align-items-end rc-action">
                    <div class="col">
                        <select id="bs-account" class="form-select form-select-sm" required>
                            <option value="">Select account…</option>
                            @forelse($accounts as $a)
                                <option value="{{ $a->id }}">{{ $a->account_name }} ({{ ucfirst($a->type) }})</option>
                            @empty
                                <option value="" disabled>No active accounts</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-danger btn-sm"><i class="icon-base ti tabler-arrow-right"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Machinery --}}
    <div class="col-xl-4 col-md-6">
        <div class="card rc-card h-100">
            <div class="rc-card-accent bg-secondary"></div>
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-2">
                    <div class="rc-icon bg-secondary bg-opacity-10 text-secondary me-2"><i class="icon-base ti tabler-engine"></i></div>
                    <div class="rc-title">Machinery Hourly Report</div>
                </div>
                <p class="rc-desc">Har machine kitne ghante chali, kitna cost aaya — sites-wise total hours and cost.</p>
                <div class="rc-action mt-auto">
                    <a href="{{ route('reports.machinery') }}" class="btn btn-secondary btn-sm w-100"><i class="icon-base ti tabler-external-link me-1"></i>Open Report</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection