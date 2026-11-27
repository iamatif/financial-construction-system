@extends('backend.layouts.master')

@section('title', 'Expense Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="card-title mb-0">Expense #{{ $otherExpense->id }}</h5>
                <div class="d-flex gap-1">
                    <a href="{{ route('other_expenses.edit', $otherExpense->id) }}" class="btn btn-warning btn-sm"><i class="icon-base ti tabler-pencil me-1"></i>Edit</a>
                    <a href="{{ route('other_expenses.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Site</div>
                        <h6 class="mb-0">{{ $otherExpense->site->name ?? '—' }}</h6>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Expense Date</div>
                        <h6 class="mb-0">{{ $otherExpense->expense_date ? $otherExpense->expense_date->format('d M Y') : '—' }}</h6>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Category</div>
                        <h6 class="mb-0"><span class="badge bg-label-{{ $otherExpense->category_badge }}">{{ $otherExpense->category ?: 'Other' }}</span></h6>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Paid From</div>
                        <h6 class="mb-0"><span class="badge bg-label-secondary">{{ $otherExpense->bankAccount->account_name ?? '—' }}</span></h6>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Amount</div>
                        <h4 class="mb-0 text-danger fw-bold">{{ $currency }} {{ number_format($otherExpense->amount, 2) }}</h4>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Receipt</div>
                        @if($otherExpense->attachment)
                            <a href="{{ route('media.download', ['expense', $otherExpense->id, basename($otherExpense->attachment), 'inline' => 1], false) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="icon-base ti tabler-photo me-1"></i>View Receipt</a>
                        @else
                            <h6 class="mb-0 text-muted">No receipt</h6>
                        @endif
                    </div>
                </div>

                @if($otherExpense->description)
                    <div class="mb-3">
                        <div class="text-muted small">Description</div>
                        <p class="mb-0">{{ $otherExpense->description }}</p>
                    </div>
                @endif

                <hr>
                <div class="text-muted small">
                    Recorded {{ $otherExpense->created_at ? $otherExpense->created_at->format('d M Y, h:i A') : '—' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
