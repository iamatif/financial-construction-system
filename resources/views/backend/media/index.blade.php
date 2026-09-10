@extends('backend.layouts.master')

@section('title', 'Global Media Gallery')

@section('scripts')
<script>
    $(document).ready(function () {
        const lightbox = $('#media-lightbox');
        const lbImg = $('#lightbox-img');
        const lbTitle = $('#lightbox-title');
        const lbLink = $('#lightbox-link');
        const lbDownload = $('#lightbox-download');

        $('.media-thumb').on('click', function () {
            const src = $(this).data('src');
            const title = $(this).data('title');
            const rec = $(this).data('record');
            const dl = $(this).data('download');
            const isImg = $(this).data('image') === 1;
            if (!isImg) {
                if (rec) window.location = rec;
                return;
            }
            lbImg.attr('src', src);
            lbTitle.text(title || '');
            if (rec) { lbLink.attr('href', rec).removeClass('d-none'); } else { lbLink.addClass('d-none'); }
            lbDownload.attr('href', dl);
            lightbox.fadeIn(150);
        });

        $('.lightbox-close, .lightbox-backdrop').on('click', function () {
            lightbox.fadeOut(120);
        });
        $(document).on('keyup', function (e) { if (e.key === 'Escape') lightbox.fadeOut(120); });
    });
</script>
<style>
    #media-lightbox { display:none; position:fixed; inset:0; z-index:1080; }
    .lightbox-backdrop { position:absolute; inset:0; background:rgba(0,0,0,.85); }
    .lightbox-content { position:relative; z-index:2; max-width:920px; margin:4vh auto; padding:0 16px; }
    #lightbox-img { max-width:100%; max-height:72vh; border-radius:8px; display:block; margin:0 auto; box-shadow:0 10px 40px rgba(0,0,0,.5); }
    .media-thumb { cursor:pointer; }
</style>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-warning me-3"><i class="icon-base ti tabler-photo"></i></span>
            <div>
                <h5 class="mb-0 fw-bold">Global Media Gallery</h5>
                <div class="text-muted small">Every uploaded file in one place — click a record to jump to it, or download the file.</div>
            </div>
        </div></div>
    </div>
</div>

{{-- SUMMARY / FILTERS --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted">Type</label>
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all" @selected($type === 'all')>All files ({{ $summary->total }})</option>
                    <option value="payment" @selected($type === 'payment')>Payment Proofs ({{ $summary->payment }})</option>
                    <option value="bill" @selected($type === 'bill')>Bill Attachments ({{ $summary->bill }})</option>
                    <option value="expense" @selected($type === 'expense')>Expense Receipts ({{ $summary->expense }})</option>
                    <option value="fund" @selected($type === 'fund')>Fund Attachments ({{ $summary->fund }})</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted">Search</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search title…">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('media.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- GRID --}}
<div class="row g-3">
    @forelse($items as $it)
    <div class="col-xl-3 col-md-4 col-sm-6 col-6">
        <div class="card h-100">
            <div class="card-body p-2">
                @if($it->is_image)
                    <div class="ratio ratio-4x3 overflow-hidden rounded media-thumb"
                         data-src="{{ $it->url }}" data-title="{{ $it->title }}"
                         data-record="{{ $it->record_url }}" data-download="{{ $it->download }}" data-image="1">
                        <img src="{{ $it->url }}" class="object-fit-cover w-100 h-100" alt="{{ $it->title }}">
                    </div>
                @else
                    <a href="{{ $it->record_url }}" class="d-block text-decoration-none">
                        <div class="ratio ratio-4x3 rounded bg-label-secondary d-flex align-items-center justify-content-center media-thumb"
                             data-src="" data-title="{{ $it->title }}" data-download="{{ $it->download }}" data-image="0">
                            <i class="icon-base ti tabler-file-text fs-1" style="font-size:3rem"></i>
                        </div>
                    </a>
                @endif
                <div class="mt-2 px-1">
                    <div class="text-truncate small fw-semibold" title="{{ $it->title }}">{{ $it->title }}</div>
                    <div class="text-muted small">{{ $it->filename }}</div>
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <span class="badge bg-label-{{ $it->type === 'payment' ? 'info' : ($it->type === 'bill' ? 'primary' : ($it->type === 'expense' ? 'success' : 'warning')) }}">
                            {{ ucfirst($it->type) }}
                        </span>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ $it->download }}" class="btn btn-outline-secondary" title="Download"><i class="icon-base ti tabler-download"></i></a>
                            @if($it->record_url)
                            <a href="{{ $it->record_url }}" class="btn btn-outline-primary" title="Open record"><i class="icon-base ti tabler-external-link"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card"><div class="card-body text-center text-muted py-5">
            <i class="icon-base ti tabler-photo-off fs-2 d-block mb-2"></i>
            No uploaded files match your filters. Upload payment proofs, bill or expense attachments to see them here.
        </div></div>
    </div>
    @endforelse
</div>

{{-- LIGHTBOX --}}
<div id="media-lightbox">
    <div class="lightbox-backdrop"></div>
    <div class="lightbox-content">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span id="lightbox-title" class="text-white fw-semibold"></span>
            <button class="btn btn-sm btn-light lightbox-close"><i class="icon-base ti tabler-x"></i> Close</button>
        </div>
        <img id="lightbox-img" src="" alt="Preview">
        <div class="d-flex gap-2 mt-3 justify-content-center">
            <a id="lightbox-download" href="#" class="btn btn-sm btn-success"><i class="icon-base ti tabler-download me-1"></i>Download</a>
            <a id="lightbox-link" href="#" class="btn btn-sm btn-primary"><i class="icon-base ti tabler-external-link me-1"></i>Open Record</a>
        </div>
    </div>
</div>
@endsection
