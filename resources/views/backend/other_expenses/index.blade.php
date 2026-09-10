@extends('backend.layouts.master')

@section('title', 'Other Site Expenses')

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
            <span class="avatar-initial rounded bg-label-danger me-3"><i class="icon-base ti tabler-receipt"></i></span>
            <div><div class="text-muted small">Total Misc Expenses</div><h5 class="mb-0 fw-bold">{{ $currency }} {{ number_format($summary->total, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-info me-3"><i class="icon-base ti tabler-list"></i></span>
            <div><div class="text-muted small">Records</div><h5 class="mb-0 fw-bold">{{ $summary->count }}</h5></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Tea &middot; Fuel &middot; Transport &middot; Stationery</div>
                <small class="text-muted">Direct payments — no outstanding</small>
            </div>
            <a href="{{ route('other_expenses.create') }}" class="btn btn-danger btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Add Expense</a>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Expense History</h5>
        <a href="{{ route('other_expenses.create') }}" class="btn btn-danger btn-sm d-md-none">+ Add Expense</a>
    </div>

    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('other_expenses.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3 col-sm-6">
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}" {{ request('site_id') == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($summary->categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" title="From date">
            </div>
            <div class="col-md-2 col-sm-6">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" title="To date">
            </div>
            <div class="col-md-3 col-sm-12">
                <div class="btn-group w-100">
                    <button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button>
                    <a href="{{ route('other_expenses.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Site</th>
                    <th>Category</th>
                    <th>Paid From</th>
                    <th>Description</th>
                    <th class="text-end">Amount</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                    <tr>
                        <td class="fw-semibold text-muted">#{{ $e->id }}</td>
                        <td>{{ $e->expense_date ? $e->expense_date->format('d M Y') : '—' }}</td>
                        <td class="fw-semibold">{{ $e->site->name ?? '—' }}</td>
                        <td><span class="badge bg-label-{{ $e->category_badge }}">{{ $e->category ?: 'Other' }}</span></td>
                        <td><span class="badge bg-label-secondary">{{ $e->bankAccount->account_name ?? '—' }}</span></td>
                        <td class="text-muted">{{ \Illuminate\Support\Str::limit($e->description, 45) ?: '—' }}</td>
                        <td class="text-end fw-semibold text-danger">{{ $currency }} {{ number_format($e->amount, 2) }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('other_expenses.show', $e->id) }}" class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="tooltip" title="View"><i class="icon-base ti tabler-eye"></i></a>
                                <a href="{{ route('other_expenses.edit', $e->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="icon-base ti tabler-pencil"></i></a>
                                <form method="POST" action="{{ route('other_expenses.destroy', $e->id) }}" onsubmit="return confirm('Delete this expense and refund {{ $currency }} {{ number_format($e->amount, 2) }} to the account?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete"><i class="icon-base ti tabler-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No expenses recorded yet. <a href="{{ route('other_expenses.create') }}">Add a misc expense.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($expenses->hasPages())
        <div class="card-footer">{{ $expenses->links() }}</div>
    @endif
</div>
@endsection
