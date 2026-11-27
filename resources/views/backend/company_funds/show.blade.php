@extends('backend.layouts.master')

@section('title', 'Fund #' . $fund->ref_no)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif

        // Dynamic allocation rows
        var allocParties = null;

        window.getPartiesList = function () {
            if (allocParties === null) {
                try {
                    allocParties = JSON.parse($('#allocTemplateParties').text());
                } catch (e) {
                    allocParties = [];
                }
            }
            return allocParties;
        };

        window.addAllocRow = function () {
            var siteOpts = $('#allocTemplateSiteOptions').attr('data-options');
            var idx = $('#allocRows .alloc-row').length;
            var html = '<div class="alloc-row mb-2 p-2 border rounded">'
                + '<div class="row g-2 align-items-center mb-2">'
                + '<div class="col-6"><select name="allocations[' + idx + '][site_id]" class="form-select form-select-sm alloc-site" required>'
                + siteOpts + '</select></div>'
                + '<div class="col-6"><select name="allocations[' + idx + '][party_id]" class="form-select form-select-sm alloc-party"><option value="">— Contractor / Vendor —</option></select></div>'
                + '</div>'
                + '<div class="row g-2 align-items-center mb-2">'
                + '<div class="col-7"><input type="number" step="0.01" min="0.01" name="allocations[' + idx + '][amount]" class="form-control form-control-sm amount-input" placeholder="Amount" required /></div>'
                + '<div class="col-5"><input type="date" name="allocations[' + idx + '][allocation_date]" class="form-control form-control-sm" value="' + new Date().toISOString().split('T')[0] + '" /></div>'
                + '</div>'
                + '<div class="row g-2 align-items-center">'
                + '<div class="col-11"><input type="text" name="allocations[' + idx + '][notes]" class="form-control form-control-sm" placeholder="Notes (e.g. proof/comment)" maxlength="500" /></div>'
                + '<div class="col-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="this.closest(\'.alloc-row\').remove(); updateAllocTotal();"><i class="icon-base ti tabler-x"></i></button></div>'
                + '</div>'
                + '<div class="mt-2"><input type="file" name="allocations[' + idx + '][attachment]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf,.webp" /></div>'
                + '</div>';
            $('#allocRows').append(html);
            fillParties($('#allocRows .alloc-row').last());
            updateAllocTotal();
        };

        window.fillParties = function (row) {
            var partySelect = $(row).find('.alloc-party');
            var allParties = window.getPartiesList();

            var opts = '<option value="">— Contractor / Vendor —</option>';
            allParties.forEach(function (p) {
                var label = p.party_name + (p.party_type ? ' (' + p.party_type + ')' : '');
                opts += '<option value="' + p.party_id + '">' + label.replace(/</g, '&lt;') + '</option>';
            });
            partySelect.html(opts);
            updateAllocTotal();
        };

        window.updateAllocTotal = function () {
            var total = 0;
            $('.amount-input').each(function () { total += parseFloat($(this).val()) || 0; });
            $('#allocTotal').text(total.toFixed(2));
            var available = parseFloat($('#fundAvailable').data('value'));
            var exceed = total > available;
            $('#allocTotal').removeClass('text-danger text-success').addClass(exceed ? 'text-danger' : 'text-success');
        };

        $(document).on('input', '.amount-input', updateAllocTotal);
    });
</script>
@endsection

@section('content')
<div class="row g-4">
    {{-- FUND DETAILS --}}
    <div class="col-xl-7 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Fund Details — {{ $fund->ref_no }}</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('company_funds.edit', $fund->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <a href="{{ route('company_funds.index') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row text-center g-3 mb-4">
                    <div class="col-4">
                        <h4 class="mb-0 text-success">{{ number_format($fund->amount, 2) }}</h4>
                        <small class="text-muted">Fund Amount</small>
                    </div>
                    <div class="col-4">
                        <h4 class="mb-0 text-primary">{{ number_format($fund->allocated_total, 2) }}</h4>
                        <small class="text-muted">Allocated</small>
                    </div>
                    <div class="col-4">
                        <h4 class="mb-0 text-warning">{{ number_format($fund->remaining, 2) }}</h4>
                        <small class="text-muted">Remaining</small>
                    </div>
                </div>

                <table class="table table-sm table-borderless">
                    <tr><th class="w-25">Received Date</th><td>{{ $fund->received_date ? $fund->received_date->format('d M Y') : '—' }}</td></tr>
                    <tr><th>Account</th><td>{{ $fund->bankAccount->account_name ?? '—' }} ({{ ucfirst($fund->bankAccount->type ?? '') }})</td></tr>
                    <tr><th>Payment Method</th><td>{{ $fund->payment_method }}</td></tr>
                    <tr><th>Ref No</th><td>{{ $fund->ref_no }}</td></tr>
                    <tr><th>Notes</th><td>{{ $fund->notes ?? '—' }}</td></tr>
                    <tr><th>Attachment</th>
                        <td>
                            @if($fund->attachment)
                                <a href="{{ route('media.download', ['fund', $fund->id, basename($fund->attachment), 'inline' => 1], false) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="icon-base ti tabler-download me-1"></i>View Proof
                                </a>
                            @else
                                <span class="text-muted">No attachment</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <h6 class="mt-4 mb-2">Allocated Sites</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Site</th>
                                <th>Contractor / Vendor</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Notes / Proof</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fund->allocations as $alloc)
                            <tr>
                                <td>{{ $alloc->site->name ?? '—' }}</td>
                                <td>
                                    @if($alloc->party)
                                        {{ $alloc->party->name }}
                                        <span class="badge bg-label-info ms-1 text-capitalize">{{ $alloc->party->type }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ number_format($alloc->amount, 2) }}</td>
                                <td>{{ $alloc->allocation_date ? $alloc->allocation_date->format('d M Y') : '—' }}</td>
                                <td>
                                    {{ $alloc->notes ?? '—' }}
                                    @if($alloc->attachment)
                                        <a href="{{ route('media.download', ['allocation', $alloc->id, basename($alloc->attachment), 'inline' => 1], false) }}" target="_blank" class="d-block small text-primary"><i class="icon-base ti tabler-download me-1"></i>Proof</a>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('company_funds.allocations.destroy', $alloc->id) }}" onsubmit="return confirm('Remove this allocation?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Remove"><i class="icon-base ti tabler-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted">No allocations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ALLOCATION FORM --}}
    <div class="col-xl-5 col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Allocate to Sites</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-light border mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Fund Available:</span>
                        <strong id="fundAvailable" data-value="{{ $fund->remaining }}">{{ number_format($fund->remaining, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>To Allocate:</span>
                        <strong id="allocTotal">0.00</strong>
                    </div>
                </div>

                <form method="POST" action="{{ route('company_funds.allocate', $fund->id) }}" id="allocForm" enctype="multipart/form-data">
                    @csrf
                    <div id="allocRows"></div>

                    <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addAllocRow()">
                        <i class="icon-base ti tabler-plus me-1"></i>Add Site
                    </button>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="replace" value="1" id="replaceAll">
                        <label class="form-check-label" for="replaceAll">Replace existing allocations (instead of adding)</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save Allocation</button>
                </form>
            </div>
        </div>
    </div>
</div>

@php
    $siteOptions = '';
    foreach ($sites as $s) {
        $siteOptions .= "<option value=\"{$s->id}\">" . e($s->name) . "</option>";
    }
    $partiesArr = $parties
        ->map(fn ($p) => [
            'party_id' => (int) $p->id,
            'party_name' => $p->name,
            'party_type' => $p->type,
        ])
        ->values()
        ->toArray();
@endphp
{{-- Site options + full party list served as JSON so the dynamic rows can rebuild options --}}
<div id="allocTemplateSiteOptions" data-options="{{ $siteOptions }}" class="d-none"></div>
<script type="application/json" id="allocTemplateParties">{!! json_encode($partiesArr) !!}</script>
@endsection
