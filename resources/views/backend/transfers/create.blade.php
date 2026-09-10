@extends('backend.layouts.master')

@section('title', 'New Internal Transfer')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif

        function enforceDifferent() {
            var from = $('#from_account_id').val();
            var to = $('#to_account_id').val();
            if (from && to && from === to) {
                toastr.error('Source and destination accounts cannot be the same.');
                $('#to_account_id').val('');
            }
        }

        $('#to_account_id').on('change', enforceDifferent);
        $('#from_account_id').on('change', enforceDifferent);
    });
</script>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Internal Transfer (Bank ↔ Cash)</h5></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="alert alert-info" role="alert">
                    <i class="icon-base ti tabler-info-circle me-1"></i>
                    Move money between your own accounts, e.g. withdraw Bank balance into Office Cash before paying labourers.
                </div>

                <form method="POST" action="{{ route('transfers.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="from_account_id">From Account <span class="text-danger">*</span></label>
                            <select class="form-select @error('from_account_id') is-invalid @enderror" id="from_account_id" name="from_account_id" required>
                                <option value="">Select source</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" {{ old('from_account_id') == $a->id ? 'selected' : '' }}>
                                        {{ $a->account_name }} ({{ ucfirst($a->type) }}) — Rs {{ number_format($a->current_balance, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('from_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="to_account_id">To Account <span class="text-danger">*</span></label>
                            <select class="form-select @error('to_account_id') is-invalid @enderror" id="to_account_id" name="to_account_id" required>
                                <option value="">Select destination</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" {{ old('to_account_id') == $a->id ? 'selected' : '' }}>
                                        {{ $a->account_name }} ({{ ucfirst($a->type) }}) — Rs {{ number_format($a->current_balance, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('to_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="amount">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required />
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="transfer_date">Transfer Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('transfer_date') is-invalid @enderror" id="transfer_date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" required />
                            @error('transfer_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                            <small class="text-muted">Optional reason, e.g. "Cash for daily wages".</small>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Complete Transfer</button>
                        <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
