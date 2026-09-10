@extends('backend.layouts.master')

@section('title', 'Internal Transfers')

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
            <span class="avatar-initial rounded bg-label-warning me-3"><i class="icon-base ti tabler-arrows-right-left"></i></span>
            <div><div class="text-muted small">Total Transferred</div><h5 class="mb-0 fw-bold">{{ $currency }} {{ number_format($summary->total, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-info me-3"><i class="icon-base ti tabler-transfer"></i></span>
            <div><div class="text-muted small">Transfers</div><h5 class="mb-0 fw-bold">{{ $summary->count }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Move Cash Between Accounts</div>
                <small class="text-muted">Bank → Cash or Cash → Bank</small>
            </div>
            <a href="{{ route('transfers.create') }}" class="btn btn-warning btn-sm"><i class="icon-base ti tabler-plus me-1"></i>New Transfer</a>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Transfer History</h5>
        <a href="{{ route('transfers.create') }}" class="btn btn-warning btn-sm d-md-none">+ New Transfer</a>
    </div>

    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('transfers.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4 col-sm-6">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" title="From date">
            </div>
            <div class="col-md-4 col-sm-6">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" title="To date">
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="btn-group w-100">
                    <button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button>
                    <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>From Account</th>
                    <th>To Account</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th class="text-end">Amount</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transfers as $t)
                    <tr>
                        <td class="fw-semibold text-muted">#{{ $t->id }}</td>
                        <td>
                            <span class="badge bg-label-danger">{{ $t->fromAccount->account_name ?? '—' }}</span>
                        </td>
                        <td>
                            <span class="badge bg-label-success">{{ $t->toAccount->account_name ?? '—' }}</span>
                        </td>
                        <td>{{ $t->transfer_date ? $t->transfer_date->format('d M Y') : '—' }}</td>
                        <td class="text-muted">{{ $t->notes ?: '—' }}</td>
                        <td class="text-end fw-semibold">{{ $currency }} {{ number_format($t->amount, 2) }}</td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('transfers.destroy', $t->id) }}" onsubmit="return confirm('Reverse this transfer and restore both balances?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Reverse"><i class="icon-base ti tabler-revert"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No transfers yet. <a href="{{ route('transfers.create') }}">Move money between accounts.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transfers->hasPages())
        <div class="card-footer">{{ $transfers->links() }}</div>
    @endif
</div>
@endsection
