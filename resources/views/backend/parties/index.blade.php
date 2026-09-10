@extends('backend.layouts.master')

@section('title', 'Parties')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();

        var timer = null;
        function go() {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var val = $('#liveSearch').val();
                var url = @js(route('parties.index')) + '?type=' + encodeURIComponent(@js($type ?? '')) + '&search=' + encodeURIComponent(val);
                window.location.href = url;
            }, 400);
        }
        $('#liveSearch').on('input', function () {
            $('#searchClear').toggleClass('d-none', $(this).val().length === 0);
            go();
        });
        $('#liveSearch').on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); go(); } });
        $('#searchClear').on('click', function () { $('#liveSearch').val('').trigger('input'); });
    });
</script>
@endsection

@section('content')

{{-- SUMMARY --}}
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-users"></i></span>
            <div><h5 class="mb-0">{{ $summary->total }}</h5><small class="text-muted">Total</small></div>
        </div></div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-info me-3"><i class="icon-base ti tabler-user"></i></span>
            <div><h5 class="mb-0">{{ $summary->contractors }}</h5><small class="text-muted">Contractors</small></div>
        </div></div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-warning me-3"><i class="icon-base ti tabler-shopping-cart"></i></span>
            <div><h5 class="mb-0">{{ $summary->vendors }}</h5><small class="text-muted">Vendors</small></div>
        </div></div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-success me-3"><i class="icon-base ti tabler-briefcase"></i></span>
            <div><h5 class="mb-0">{{ $summary->employees }}</h5><small class="text-muted">Employees</small></div>
        </div></div>
    </div>
    <div class="col-xl-4 col-md-12">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="avatar-initial rounded bg-label-danger me-3"><i class="icon-base ti tabler-wallet"></i></span>
                <div><h5 class="mb-0">{{ $currency }} {{ number_format($summary->outstanding, 2) }}</h5><small class="text-muted">Total Outstanding</small></div>
            </div>
            <a href="{{ route('parties.create') }}" class="btn btn-primary btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Add Party</a>
        </div></div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">All Parties</h5>
                <a href="{{ route('parties.create') }}" class="btn btn-primary btn-sm d-md-none">+ Add Party</a>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('parties.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="search" id="liveSearch" value="{{ $search }}" class="form-control" placeholder="Search by name, phone or CNIC..." autocomplete="off" />
                    </div>
                    <div class="col-md-auto">
                        <button type="button" id="searchClear" class="btn btn-outline-secondary {{ empty($search) ? 'd-none' : '' }}">Clear</button>
                    </div>
                    <div class="col-12 col-md-auto ms-md-auto">
                        <div class="btn-group btn-group-sm" role="group" aria-label="Type filter">
                            <a href="{{ route('parties.index') }}" class="btn {{ empty($type) ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
                            @foreach($types as $t)
                                <a href="{{ route('parties.index', ['type' => $t->value]) }}"
                                   class="btn {{ $type === $t->value ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ ucfirst($t->value) }}s
                                </a>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Phone</th>
                            <th>CNIC</th>
                            <th class="text-end">Outstanding Balance</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parties as $party)
                            <tr>
                                <td>
                                    <a href="{{ route('parties.show', $party->id) }}" class="text-heading fw-semibold">{{ $party->name }}</a>
                                </td>
                                <td>
                                    @if($party->type === 'contractor')
                                        <span class="badge bg-label-info">Contractor</span>
                                    @elseif($party->type === 'vendor')
                                        <span class="badge bg-label-warning">Vendor</span>
                                    @else
                                        <span class="badge bg-label-secondary">Employee</span>
                                    @endif
                                </td>
                                <td>{{ $party->phone }}</td>
                                <td>{{ $party->cnic ?: '—' }}</td>
                                <td class="text-end {{ $party->current_outstanding > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                    {{ $currency }} {{ number_format($party->current_outstanding, 2) }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $party->status ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $party->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1" style="white-space: nowrap;">
                                        <a href="{{ route('parties.show', $party->id) }}" class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="tooltip" title="View Profile">
                                            <i class="icon-base ti tabler-eye"></i>
                                        </a>
                                        <a href="{{ route('parties.edit', $party->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit">
                                            <i class="icon-base ti tabler-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('parties.destroy', $party->id) }}" onsubmit="return confirm('Delete {{ $party->name }}? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
                                                <i class="icon-base ti tabler-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No parties found. @if(!empty($search) || !empty($type)) Try adjusting your filters. @else <a href="{{ route('parties.create') }}">Add your first party.</a> @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($parties->hasPages())
                <div class="card-footer">
                    {{ $parties->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
