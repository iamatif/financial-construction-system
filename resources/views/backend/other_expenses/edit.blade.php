@extends('backend.layouts.master')

@section('title', 'Edit Site Expense')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif
    });
</script>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Edit Site Expense (#{{ $otherExpense->id }})</h5></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="alert alert-info" role="alert">
                    <i class="icon-base ti tabler-info-circle me-1"></i>
                    Changing the amount will adjust the source account balance accordingly (difference only).
                </div>

                <form method="POST" action="{{ route('other_expenses.update', $otherExpense->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="site_id">Site <span class="text-danger">*</span></label>
                            <select class="form-select @error('site_id') is-invalid @enderror" id="site_id" name="site_id" required>
                                <option value="">Select site</option>
                                @foreach($sites as $site)
                                    <option value="{{ $site->id }}" {{ old('site_id', $otherExpense->site_id) == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                                @endforeach
                            </select>
                            @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="bank_account_id">Paid From (Bank / Cash) <span class="text-danger">*</span></label>
                            <select class="form-select @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                <option value="">Select account</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" {{ old('bank_account_id', $otherExpense->bank_account_id) == $a->id ? 'selected' : '' }}>
                                        {{ $a->account_name }} ({{ ucfirst($a->type) }}) — {{ $currency }} {{ number_format($a->current_balance, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="category">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                <option value="">Select category</option>
                                @foreach(['Tea', 'Fuel', 'Transport', 'Stationery', 'Site Labour', 'Tools', 'Rentals', 'Utilities', 'Food', 'Other'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $otherExpense->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="amount">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $otherExpense->amount) }}" required />
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="expense_date">Expense Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('expense_date') is-invalid @enderror" id="expense_date" name="expense_date" value="{{ old('expense_date', optional($otherExpense->expense_date)->format('Y-m-d')) }}" required />
                            @error('expense_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="attachment">Receipt (Optional)</label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept="image/*,.pdf" />
                            @if($otherExpense->attachment)
                                <small class="text-muted">Current receipt on file. Upload a new one to replace it.</small>
                            @else
                                <small class="text-muted">Max 5MB.</small>
                            @endif
                            @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $otherExpense->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Update Expense</button>
                        <a href="{{ route('other_expenses.show', $otherExpense->id) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
