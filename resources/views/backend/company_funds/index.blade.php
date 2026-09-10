@extends('backend.layouts.master')

@section('title', 'Received Funds')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif
    });
</script>
@endsection

@section('content')
{{-- SUMMARY WIDGETS --}}
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-primary me-3 p-2"><i class="icon-base ti tabler-wallet fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ number_format($summary->total_received, 2) }}</h5>
                    <small class="text-muted">Total Funds Received</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-success me-3 p-2"><i class="icon-base ti tabler-chart-pie fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ number_format($summary->total_allocated, 2) }}</h5>
                    <small class="text-muted">Total Allocated</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-warning me-3 p-2"><i class="icon-base ti tabler-hourglass fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ number_format($summary->total_unallocated, 2) }}</h5>
                    <small class="text-muted">Unallocated</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-info me-3 p-2"><i class="icon-base ti tabler-receipt-2 fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ $summary->count }}</h5>
                    <small class="text-muted">Transactions</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Received Funds</h5>
                <a href="{{ route('company_funds.create') }}" class="btn btn-primary btn-sm">+ Add New Fund</a>
            </div>

            {{-- FILTERS --}}
            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('company_funds.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label mb-1 small">From</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1 small">To</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1 small">Account</label>
                        <select name="bank_account_id" class="form-select form-select-sm">
                            <option value="">All Accounts</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}" {{ request('bank_account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->account_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1 small">Method</label>
                        <select name="payment_method" class="form-select form-select-sm">
                            <option value="">All Methods</option>
                            @foreach($paymentMethods as $m)
                                <option value="{{ $m }}" {{ request('payment_method') == $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1 small">Search (Ref / Notes)</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Ref No..." />
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="icon-base ti tabler-filter"></i></button>
                    </div>
                    @if(request()->hasAny(['from','to','bank_account_id','payment_method','search']))
                        <div class="col-12">
                            <a href="{{ route('company_funds.index') }}" class="btn btn-link btn-sm p-0">Clear filters</a>
                        </div>
                    @endif
                </form>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ref No</th>
                            <th>Date</th>
                            <th>Account</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Allocated</th>
                            <th>Remaining</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($funds as $fund)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $fund->ref_no }}</td>
                            <td>{{ $fund->received_date ? $fund->received_date->format('d M Y') : '—' }}</td>
                            <td>{{ $fund->bankAccount->account_name ?? '—' }}</td>
                            <td>{{ $fund->payment_method }}</td>
                            <td class="text-success fw-semibold">{{ number_format($fund->amount, 2) }}</td>
                            <td>{{ number_format($fund->allocated_total, 2) }}</td>
                            <td>
                                @if($fund->remaining > 0)
                                    <span class="text-warning">{{ number_format($fund->remaining, 2) }}</span>
                                @else
                                    <span class="badge bg-label-success">Fully Allocated</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('company_funds.show', $fund->id) }}" class="btn btn-sm btn-icon btn-outline-info" title="View" data-bs-toggle="tooltip"><i class="icon-base ti tabler-eye"></i></a>
                                <a href="{{ route('company_funds.edit', $fund->id) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit" data-bs-toggle="tooltip"><i class="icon-base ti tabler-edit"></i></a>
                                <form method="POST" action="{{ route('company_funds.destroy', $fund->id) }}" onsubmit="return confirm('Delete this fund? Bank balance will be decreased.')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete" data-bs-toggle="tooltip"><i class="icon-base ti tabler-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No funds received yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
