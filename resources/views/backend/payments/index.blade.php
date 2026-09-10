@extends('backend.layouts.master')

@section('title', 'Payment History')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
@endsection

@section('content')

{{-- SUMMARY --}}
<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-cash"></i></span>
            <div><div class="text-muted small">Total Paid Out</div><h5 class="mb-0 fw-bold">{{ $currency }} {{ number_format($summary->total, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-info me-3"><i class="icon-base ti tabler-calendar-month"></i></span>
            <div><div class="text-muted small">This Month</div><h5 class="mb-0 fw-bold text-info">{{ $currency }} {{ number_format($summary->this_month, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Payments</div>
                <h5 class="mb-0 fw-bold">{{ $summary->count }}</h5>
            </div>
            <a href="{{ route('payments.create') }}" class="btn btn-primary btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Record Payment</a>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">All Payments</h5>
        <a href="{{ route('payments.create') }}" class="btn btn-primary btn-sm d-md-none">+ Record Payment</a>
    </div>

    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3 col-sm-6">
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $s)<option value="{{ $s->id }}" {{ request('site_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="party_id" class="form-select form-select-sm">
                    <option value="">All Parties</option>
                    @foreach($parties as $p)<option value="{{ $p->id }}" {{ request('party_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" placeholder="From" title="From date">
            </div>
            <div class="col-md-2 col-sm-6">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" placeholder="To" title="To date">
            </div>
            <div class="col-md-2 col-sm-12">
                <div class="btn-group w-100">
                    <button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button>
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Payment No</th>
                    <th>Party</th>
                    <th>Site</th>
                    <th>Account</th>
                    <th>Bill</th>
                    <th>Date</th>
                    <th class="text-end">Amount</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                    <tr>
                        <td class="fw-semibold">{{ $pay->payment_no }}</td>
                        <td><a href="{{ route('parties.show', $pay->party_id) }}" class="text-heading">{{ $pay->party->name ?? '—' }}</a></td>
                        <td>{{ $pay->site->name ?? '—' }}</td>
                        <td>{{ $pay->bankAccount->account_name ?? '—' }}</td>
                        <td>
                            @if($pay->bill)
                                <a href="{{ route('bills.show', $pay->bill_id) }}" class="text-heading">{{ $pay->bill->bill_no }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '—' }}</td>
                        <td class="text-end text-danger fw-semibold">{{ $currency }} {{ number_format($pay->amount, 2) }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1" style="white-space: nowrap;">
                                <a href="{{ route('payments.show', $pay->id) }}" class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="tooltip" title="View"><i class="icon-base ti tabler-eye"></i></a>
                                <a href="{{ route('payments.edit', $pay->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="icon-base ti tabler-pencil"></i></a>
                                <form method="POST" action="{{ route('payments.destroy', $pay->id) }}" onsubmit="return confirm('Delete {{ $pay->payment_no }}? Balances will be reverted.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete"><i class="icon-base ti tabler-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No payments found. <a href="{{ route('payments.create') }}">Record your first payment.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="card-footer">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
