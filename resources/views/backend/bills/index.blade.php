@extends('backend.layouts.master')

@section('title', 'Incoming Bills')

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
    <div class="col-xl-3 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-file-invoice"></i></span>
            <div><div class="text-muted small">Total Billed</div><h5 class="mb-0 fw-bold">{{ $currency }} {{ number_format($summary->total_billed, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-success me-3"><i class="icon-base ti tabler-cash"></i></span>
            <div><div class="text-muted small">Paid</div><h5 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($summary->total_paid, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-danger me-3"><i class="icon-base ti tabler-wallet"></i></span>
            <div><div class="text-muted small">Outstanding</div><h5 class="mb-0 fw-bold text-danger">{{ $currency }} {{ number_format($summary->outstanding, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Bills</div>
                <h5 class="mb-0 fw-bold">{{ $summary->count }}</h5>
                <small class="text-muted">{{ $summary->unpaid }} unpaid • {{ $summary->partial }} partial • {{ $summary->paid }} paid</small>
            </div>
            <a href="{{ route('bills.create') }}" class="btn btn-primary btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Record Bill</a>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">All Bills</h5>
        <a href="{{ route('bills.create') }}" class="btn btn-primary btn-sm d-md-none">+ Record Bill</a>
    </div>

    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('bills.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3 col-sm-6">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search bill no / party..." />
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $s)<option value="{{ $s->id }}" {{ request('site_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="party_id" class="form-select form-select-sm">
                    <option value="">All Parties</option>
                    @foreach($parties as $p)<option value="{{ $p->id }}" {{ request('party_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach($statuses as $s)<option value="{{ $s->value }}" {{ request('status') == $s->value ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s->value)) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-12">
                <div class="btn-group w-100">
                    <button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button>
                    <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Bill No</th>
                    <th>Party</th>
                    <th>Site</th>
                    <th>Date</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Paid</th>
                    <th class="text-end">Balance</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bills as $bill)
                    <tr>
                        <td class="fw-semibold">{{ $bill->bill_no }}</td>
                        <td><a href="{{ route('parties.show', $bill->party_id) }}" class="text-heading">{{ $bill->party->name ?? '—' }}</a></td>
                        <td>{{ $bill->site->name ?? '—' }}</td>
                        <td>{{ $bill->bill_date ? $bill->bill_date->format('d M Y') : '—' }}</td>
                        <td class="text-end">{{ $currency }} {{ number_format($bill->total_amount, 2) }}</td>
                        <td class="text-end text-success">{{ $currency }} {{ number_format($bill->paid_amount, 2) }}</td>
                        <td class="text-end text-danger">{{ $currency }} {{ number_format($bill->balance_amount, 2) }}</td>
                        <td class="text-center">
                            <span class="badge bg-label-{{ $bill->status_badge }}">{{ ucfirst(str_replace('_',' ',$bill->status)) }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1" style="white-space: nowrap;">
                                <a href="{{ route('bills.show', $bill->id) }}" class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="tooltip" title="View"><i class="icon-base ti tabler-eye"></i></a>
                                <a href="{{ route('bills.edit', $bill->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="icon-base ti tabler-pencil"></i></a>
                                <form method="POST" action="{{ route('bills.destroy', $bill->id) }}" onsubmit="return confirm('Delete {{ $bill->bill_no }}? Party outstanding will be reverted.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete"><i class="icon-base ti tabler-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No bills found. <a href="{{ route('bills.create') }}">Record your first bill.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bills->hasPages())
        <div class="card-footer">{{ $bills->links() }}</div>
    @endif
</div>
@endsection
