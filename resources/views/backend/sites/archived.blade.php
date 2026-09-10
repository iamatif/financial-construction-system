@extends('backend.layouts.master')

@section('title', 'Archived Sites')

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

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Archived Sites</h5>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('sites.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="icon-base ti tabler-arrow-left me-1"></i>Back to All Sites
                    </a>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('sites.archived') }}" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Type to search archived sites..." autocomplete="off" />
                    </div>
                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="icon-base ti tabler-search me-1"></i>Search
                        </button>
                        @if(!empty($search))
                            <a href="{{ route('sites.archived') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                        @endif
                    </div>
                </form>
                <div class="mt-2 small text-muted">
                    <i class="icon-base ti tabler-archive me-1"></i>Archived sites are hidden from lists &amp; dashboards but their history is kept. Restore to bring them back.
                </div>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Site Name</th>
                            <th>Location</th>
                            <th>Total Budget</th>
                            <th>Archived On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($sites as $site)
                        @php $site->loadCount(['bills', 'payments', 'allocations', 'machineryLogs', 'otherExpenses']); @endphp
                        <tr>
                            <td>{{ $site->id }}</td>
                            <td class="fw-semibold">{{ $site->name }}</td>
                            <td>{{ $site->location ?? '—' }}</td>
                            <td>{{ $currency }} {{ number_format($site->total_budget, 2) }}</td>
                            <td class="text-nowrap">{{ optional($site->deleted_at)->format('d M Y') }} <span class="text-muted small">{{ optional($site->deleted_at)->format('h:i A') }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('sites.restore', $site->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-success" title="Restore Site" data-bs-toggle="tooltip">
                                        <i class="icon-base ti tabler-rotate-clockwise"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('sites.destroy-archived', $site->id) }}"
                                      onsubmit="return confirm('Delete {{ $site->name }} permanently? This will ALSO delete {{ $site->bills_count + $site->payments_count + $site->allocations_count + $site->machineryLogs_count + $site->otherExpenses_count }} related record(s) (bills, payments, logs, expenses, allocations). This cannot be undone.')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Permanently" data-bs-toggle="tooltip">
                                        <i class="icon-base ti tabler-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No archived sites found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                {{ $sites->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection