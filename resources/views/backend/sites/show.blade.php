@extends('backend.layouts.master')

@section('title', $site->name)

@section('content')
@php
    $util = $site->budget_utilization;
    $isHigh = $site->high_utilization;
    $spent = $site->total_spent;
    $remaining = max($site->total_budget - $spent, 0);
@endphp

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="mb-1">{{ $site->name }}</h4>
                        <span class="text-muted"><i class="icon-base ti tabler-map-pin me-1"></i>{{ $site->location ?? 'No location' }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('sites.edit', $site->id) }}" class="btn btn-outline-primary btn-sm">Edit Site</a>
                        <a href="{{ route('sites.index') }}" class="btn btn-outline-secondary btn-sm">← Back to Sites</a>
                    </div>
                </div>

                <div class="row text-center g-4">
                    <div class="col-3">
                        <h2 class="mb-0 text-success">{{ $currency }} {{ number_format($site->total_budget, 2) }}</h2>
                        <small class="text-muted">Total Budget</small>
                    </div>
                    <div class="col-3">
                        <h2 class="mb-0 text-primary">{{ $currency }} {{ number_format($spent, 2) }}</h2>
                        <small class="text-muted">Total Spent</small>
                    </div>
                    <div class="col-3">
                        <h2 class="mb-0 text-info">{{ $currency }} {{ number_format($remaining, 2) }}</h2>
                        <small class="text-muted">Remaining</small>
                    </div>
                    <div class="col-3">
                        <h2 class="mb-0 {{ $isHigh ? 'text-danger' : 'text-success' }}">{{ $util }}%</h2>
                        <small class="text-muted">Utilization</small>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Budget Used</span>
                        <span class="fw-semibold {{ $isHigh ? 'text-danger' : 'text-success' }}">{{ $util }}%</span>
                    </div>
                    <div class="progress" style="height:12px;">
                        <div class="progress-bar {{ $util > 80 ? 'bg-danger' : ($util > 50 ? 'bg-warning' : 'bg-success') }}" role="progressbar" style="width: {{ min($util, 100) }}%" aria-valuenow="{{ $util }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    @if($isHigh)
                        <div class="alert alert-danger mt-3 mb-0"><i class="icon-base ti tabler-alert-triangle me-1"></i>This site has exceeded 80% of its total budget. High utilization alert!</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABS --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="siteTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="overview-tab" data-bs-toggle="pill" href="#overview" role="tab">Overview</a></li>
                    <li class="nav-item"><a class="nav-link" id="contractors-tab" data-bs-toggle="pill" href="#contractors" role="tab">Contractors</a></li>
                    <li class="nav-item"><a class="nav-link" id="bills-tab" data-bs-toggle="pill" href="#bills" role="tab">Bills</a></li>
                    <li class="nav-item"><a class="nav-link" id="payments-tab" data-bs-toggle="pill" href="#payments" role="tab">Payments</a></li>
                    <li class="nav-item"><a class="nav-link" id="expenses-tab" data-bs-toggle="pill" href="#expenses" role="tab">Expenses</a></li>
                    <li class="nav-item"><a class="nav-link" id="machinery-tab" data-bs-toggle="pill" href="#machinery" role="tab">Machinery Logs</a></li>
                    <li class="nav-item"><a class="nav-link" id="allocated-tab" data-bs-toggle="pill" href="#allocated" role="tab">Allocated Funds</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="siteTabContent">

                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr><th class="w-50">Status</th><td><span class="badge bg-label-{{ ['active'=>'success','completed'=>'info','on-hold'=>'warning','pending'=>'secondary','inactive'=>'secondary','archeived'=>'dark'][$site->status] ?? 'secondary' }} text-capitalize">{{ str_replace('-',' ',$site->status) }}</span></td></tr>
                                    <tr><th>Start Date</th><td>{{ $site->start_date ? $site->start_date->format('d M Y') : '—' }}</td></tr>
                                    <tr><th>End Date</th><td>{{ $site->end_date ? $site->end_date->format('d M Y') : '—' }}</td></tr>
                                    <tr><th>Total Budget</th><td>{{ $currency }} {{ number_format($site->total_budget, 2) }}</td></tr>
                                    <tr><th>Total Spent</th><td>{{ $currency }} {{ number_format($spent, 2) }}</td></tr>
                                    <tr><th>Budget Utilization</th><td><span class="{{ $isHigh ? 'text-danger fw-semibold' : 'text-success fw-semibold' }}">{{ $util }}%</span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-2">Notes</h6>
                                <p class="text-muted">{{ $site->notes ?? 'No notes available.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="contractors" role="tabpanel">
                        <div class="text-center text-muted py-5"><i class="icon-base ti tabler-construction fs-2 mb-2 d-block"></i>Contractors module coming soon.</div>
                    </div>
                    <div class="tab-pane fade" id="bills" role="tabpanel">
                        @if($site->bills->count())
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead><tr><th>Bill No</th><th>Total</th><th>Paid</th><th>Balance</th><th>Date</th></tr></thead>
                                    <tbody>
                                        @foreach($site->bills as $bill)
                                        <tr>
                                            <td>{{ $bill->bill_no }}</td>
                                            <td>{{ $currency }} {{ number_format($bill->total_amount, 2) }}</td>
                                            <td>{{ $currency }} {{ number_format($bill->paid_amount, 2) }}</td>
                                            <td>{{ $currency }} {{ number_format($bill->balance_amount, 2) }}</td>
                                            <td>{{ $bill->bill_date }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-5">No bills recorded for this site yet.</div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="payments" role="tabpanel">
                        <div class="text-center text-muted py-5"><i class="icon-base ti tabler-cash fs-2 mb-2 d-block"></i>Payments module coming soon.</div>
                    </div>
                    <div class="tab-pane fade" id="expenses" role="tabpanel">
                        <div class="text-center text-muted py-5"><i class="icon-base ti tabler-report-money fs-2 mb-2 d-block"></i>Expenses module coming soon.</div>
                    </div>
                    <div class="tab-pane fade" id="machinery" role="tabpanel">
                        @if($site->machineryLogs->count())
                            @php
                                $machTotalHours = $site->machineryLogs->sum('total_hours');
                                $machTotalCost = $site->machineryLogs->sum('total_amount');
                            @endphp
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Machinery Usage</h6>
                                <span class="h5 mb-0 text-primary">{{ $currency }} {{ number_format($machTotalCost, 2) }}</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead><tr><th>Machinery</th><th>Date</th><th class="text-end">Hours</th><th class="text-end">Rate</th><th class="text-end">Total</th></tr></thead>
                                    <tbody>
                                        @foreach($site->machineryLogs as $log)
                                        <tr>
                                            <td class="fw-semibold">{{ $log->machinery->name ?? '—' }}</td>
                                            <td>{{ $log->work_date ? $log->work_date->format('d M Y') : '—' }}</td>
                                            <td class="text-end">{{ number_format($log->total_hours, 2) }}</td>
                                            <td class="text-end">{{ $currency }} {{ number_format($log->rate_at_time, 2) }}</td>
                                            <td class="text-end fw-semibold">{{ $currency }} {{ number_format($log->total_amount, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-light fw-bold">
                                            <td colspan="2">Total</td>
                                            <td class="text-end">{{ number_format($machTotalHours, 2) }}</td>
                                            <td></td>
                                            <td class="text-end">{{ $currency }} {{ number_format($machTotalCost, 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-5"><i class="icon-base ti tabler-engine fs-2 mb-2 d-block"></i>No machinery logs for this site yet.</div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="allocated" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Total Allocated to this Site</h6>
                            <span class="h4 mb-0 text-primary">{{ $currency }} {{ number_format($allocatedTotal, 2) }}</span>
                        </div>
                        @if($site->allocations->count())
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead><tr><th>Fund Ref</th><th>Amount</th><th>Date</th><th>Notes</th></tr></thead>
                                    <tbody>
                                        @foreach($site->allocations as $alloc)
                                        <tr>
                                            <td class="fw-semibold">{{ $alloc->companyFund->ref_no ?? '—' }}</td>
                                            <td>{{ $currency }} {{ number_format($alloc->amount, 2) }}</td>
                                            <td>{{ $alloc->allocation_date ? $alloc->allocation_date->format('d M Y') : '—' }}</td>
                                            <td>{{ $alloc->notes ?? '—' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-5"><i class="icon-base ti tabler-wallet fs-2 mb-2 d-block"></i>No funds allocated to this site yet.</div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
