@extends('backend.layouts.master')

@section('title', 'All Sites')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();

        var q = {{ Js::from($search ?? '') }};
        var sort = {{ Js::from($sort ?? 'latest') }};
        var timer = null;

        function go() {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var val = $('#liveSearch').val();
                var url = '{{ route('sites.index') }}' + '?sort=' + encodeURIComponent(sort) + '&search=' + encodeURIComponent(val);
                window.location.href = url;
            }, 400);
        }

        $('#liveSearch').on('input', function () {
            $('#searchClear').toggleClass('d-none', $(this).val().length === 0);
            go();
        });

        $('#liveSearch').on('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); go(); }
        });

        $('#searchClear').on('click', function () {
            $('#liveSearch').val('').trigger('input');
        });
    });
</script>
@endsection

@section('content')

{{-- SUMMARY BOXES --}}
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-primary me-3 p-2"><i class="icon-base ti tabler-building fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ $totals->sites }}</h5>
                    <small class="text-muted">Total Sites</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-success me-3 p-2"><i class="icon-base ti tabler-rocket fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ $totals->active }}</h5>
                    <small class="text-muted">Active Sites</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded bg-label-info me-3 p-2"><i class="icon-base ti tabler-wallet fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ $currency }} {{ number_format($totals->budget, 2) }}</h5>
                    <small class="text-muted">Total Budget</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="badge rounded {{ $totals->high_util ? 'bg-label-danger' : 'bg-label-secondary' }} me-3 p-2"><i class="icon-base ti tabler-alert-triangle fs-3"></i></div>
                <div>
                    <h5 class="mb-0">{{ $totals->high_util }}</h5>
                    <small class="text-muted">High Utilization Alerts</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">All Sites</h5>
                <div class="d-flex gap-2 align-items-center">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="icon-base ti tabler-download me-1"></i>Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('sites.export', 'pdf') }}">Export PDF</a></li>
                            <li><a class="dropdown-item" href="{{ route('sites.export', 'excel') }}">Export Excel</a></li>
                            <li><a class="dropdown-item" href="{{ route('sites.export', 'csv') }}">Export CSV</a></li>
                            <li><a class="dropdown-item" href="{{ route('sites.export', 'txt') }}">Export Text</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('sites.create') }}" class="btn btn-primary btn-sm">+ Add New Site</a>
                    <a href="{{ route('sites.archived') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="icon-base ti tabler-archive me-1"></i>Archived
                    </a>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('sites.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="search" id="liveSearch" value="{{ $search ?? '' }}" class="form-control" placeholder="Type to search sites..." autocomplete="off" />
                    </div>
                    <div class="col-md-auto">
                        <button type="button" id="searchClear" class="btn btn-outline-secondary {{ empty($search) ? 'd-none' : '' }}">Clear</button>
                    </div>
                    <div class="col-md-auto ms-auto d-flex align-items-center gap-1 btn-group btn-group-sm" role="group" aria-label="Sort order">
                        <a href="{{ route('sites.index', array_merge(request()->except('sort'), ['sort' => 'latest'])) }}"
                           class="btn {{ $sort === 'latest' ? 'btn-primary' : 'btn-outline-secondary' }} {{ $sort === 'latest' ? 'text-white' : '' }}">
                            <i class="icon-base ti tabler-sort-descending me-1"></i>Latest
                            @if($sort === 'latest')<i class="icon-base ti tabler-check ms-1"></i>@endif
                        </a>
                        <a href="{{ route('sites.index', array_merge(request()->except('sort'), ['sort' => 'oldest'])) }}"
                           class="btn {{ $sort === 'oldest' ? 'btn-primary' : 'btn-outline-secondary' }} {{ $sort === 'oldest' ? 'text-white' : '' }}">
                            <i class="icon-base ti tabler-sort-ascending me-1"></i>Oldest
                            @if($sort === 'oldest')<i class="icon-base ti tabler-check ms-1"></i>@endif
                        </a>
                    </div>
                </form>
                <div class="mt-2 small text-muted">
                    @if($sort === 'latest')
                        <i class="icon-base ti tabler-arrow-big-down me-1"></i>Showing <strong>Newest first</strong> (created most recently at the top).
                    @else
                        <i class="icon-base ti tabler-arrow-big-up me-1"></i>Showing <strong>Oldest first</strong> (created earliest at the top).
                    @endif
                </div>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Site Name</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Total Budget</th>
                            <th style="min-width:180px;">Budget Utilization</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($sites as $site)
                        @php
                            $util = $site->budget_utilization;
                            $isHigh = $site->high_utilization;
                        @endphp
                        <tr>
                            <td>{{ $sites->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">
                                {{ $site->name }}
                                @if($isHigh)
                                    <span class="badge bg-label-danger ms-1" title="Budget utilization exceeds 80%">High Utilization</span>
                                @endif
                            </td>
                            <td>{{ $site->location ?? '—' }}</td>
                            <td>
                                @php
                                    $badge = ['active'=>'success','completed'=>'info','on-hold'=>'warning','pending'=>'secondary','inactive'=>'secondary','archeived'=>'dark'][$site->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-label-{{ $badge }} text-capitalize">{{ str_replace('-', ' ', $site->status) }}</span>
                            </td>
                            <td>{{ $currency }} {{ number_format($site->total_budget, 2) }}</td>
                            <td>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $currency }} {{ number_format($site->total_spent, 2) }}</span>
                                    <span class="fw-semibold {{ $isHigh ? 'text-danger' : 'text-success' }}">{{ $util }}%</span>
                                </div>
                                <div class="progress" style="height:8px;">
                                    <div class="progress-bar {{ $util > 80 ? 'bg-danger' : ($util > 50 ? 'bg-warning' : 'bg-success') }}" role="progressbar" style="width: {{ min($util, 100) }}%" aria-valuenow="{{ $util }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </td>
                            <td class="text-nowrap">{{ optional($site->created_at)->format('d M Y') }} <span class="text-muted small">{{ optional($site->created_at)->format('h:i A') }}</span></td>
                            <td>
                                <a href="{{ route('sites.show', $site->id) }}" class="btn btn-sm btn-icon btn-outline-info" title="View" data-bs-toggle="tooltip">
                                    <i class="icon-base ti tabler-eye"></i>
                                </a>
                                <a href="{{ route('sites.edit', $site->id) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit" data-bs-toggle="tooltip">
                                    <i class="icon-base ti tabler-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('sites.destroy', $site->id) }}" onsubmit="return confirm('Archive this site?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-secondary" title="Archive" data-bs-toggle="tooltip">
                                        <i class="icon-base ti tabler-archive"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No sites found.</td></tr>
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
