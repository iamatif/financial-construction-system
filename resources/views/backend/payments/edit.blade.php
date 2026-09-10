@extends('backend.layouts.master')

@section('title', 'Edit Payment ' . $payment->payment_no)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif

        var currentBillId = {{ $payment->bill_id ? json_encode($payment->bill_id) : 'null' }};
        var currentSiteId = {{ json_encode(old('site_id', $payment->site_id)) }};

        function loadBills(siteId, selectedId) {
            var $bill = $('#bill_id');
            $bill.find('option:not(:first)').remove();
            if (!siteId) return;
            $bill.prop('disabled', true);
            $.getJSON('{{ route('payments.bills') }}', { site_id: siteId })
                .done(function (bills) {
                    bills.forEach(function (b) {
                        $bill.append($('<option>', { value: b.id, text: b.text, 'data-remaining': b.remaining, 'data-party': b.party_id }));
                    });
                    if (selectedId) $bill.val(selectedId);
                    if (selectedId) autoFill(selectedId);
                    $bill.prop('disabled', false);
                })
                .fail(function () { $bill.prop('disabled', false); toastr.error('Could not load bills for this site.'); });
        }

        function autoFill(billId) {
            var opt = $('#bill_id').find(':selected');
            if (!billId) return;
            if (opt.length) {
                var remaining = opt.data('remaining');
                var partyId = opt.data('party');
                if (remaining !== undefined && !{{ json_encode(old('amount') !== null) }}) { $('#amount').val(remaining); }
                if (partyId) { $('#party_id').val(partyId); }
            }
        }

        $('#site_id').on('change', function () {
            currentBillId = null;
            loadBills($(this).val());
        });

        $('#bill_id').on('change', function () {
            var opt = $(this).find(':selected');
            var remaining = opt.data('remaining');
            var partyId = opt.data('party');
            if (remaining !== undefined && !{{ json_encode(old('amount') !== null) }}) { $('#amount').val(remaining); }
            if (partyId) { $('#party_id').val(partyId); }
        });

        if (currentSiteId) {
            loadBills(currentSiteId, currentBillId);
        }
    });
</script>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Edit Payment</h5></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('payments.update', $payment->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="payment_no">Payment No</label>
                            <input type="text" class="form-control @error('payment_no') is-invalid @enderror" id="payment_no" name="payment_no" value="{{ old('payment_no', $payment->payment_no) }}" readonly />
                            @error('payment_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="payment_date">Payment Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', $payment->payment_date ? $payment->payment_date->format('Y-m-d') : date('Y-m-d')) }}" required />
                            @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="bank_account_id">Pay From (Bank / Cash) <span class="text-danger">*</span></label>
                            <select class="form-select @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                <option value="">Select account</option>
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}" {{ old('bank_account_id', $payment->bank_account_id) == $a->id ? 'selected' : '' }}>
                                        {{ $a->account_name }} ({{ ucfirst($a->type) }}) — {{ $currency }} {{ number_format($a->current_balance, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="site_id">Site <span class="text-danger">*</span></label>
                            <select class="form-select @error('site_id') is-invalid @enderror" id="site_id" name="site_id" required>
                                <option value="">Select site</option>
                                @foreach($sites as $s)<option value="{{ $s->id }}" {{ old('site_id', $payment->site_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                            </select>
                            @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="bill_id">Bill (Unpaid)</label>
                            <select class="form-select @error('bill_id') is-invalid @enderror" id="bill_id" name="bill_id">
                                <option value="">No bill / general payment</option>
                            </select>
                            <small class="text-muted">Selecting a bill auto-fills the amount and party.</small>
                            @error('bill_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="party_id">Party <span class="text-danger">*</span></label>
                            <select class="form-select @error('party_id') is-invalid @enderror" id="party_id" name="party_id" required>
                                <option value="">Select party</option>
                                @foreach($parties as $p)<option value="{{ $p->id }}" {{ old('party_id', $payment->party_id) == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ ucfirst($p->type) }})</option>@endforeach
                            </select>
                            @error('party_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="amount">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $payment->amount) }}" required />
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="ref_no">Ref No / Cheque</label>
                            <input type="text" class="form-control @error('ref_no') is-invalid @enderror" id="ref_no" name="ref_no" value="{{ old('ref_no', $payment->ref_no) }}" placeholder="Transaction ID / Cheque No" />
                            @error('ref_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="payment_proof">Payment Proof</label>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" />
                            @if($payment->payment_proof)
                                <small class="text-muted">Leave blank to keep the existing proof.</small>
                            @else
                                <small class="text-muted">Screenshot / receipt (optional).</small>
                            @endif
                            @error('payment_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes', $payment->notes) }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Payment</button>
                        <a href="{{ route('payments.show', $payment->id) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
