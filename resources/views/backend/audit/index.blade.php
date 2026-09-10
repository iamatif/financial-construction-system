@extends('backend.layouts.master')

@section('title', 'Audit Trail')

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
<div class="row mb-3">
    <div class="col-12">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-shield-check"></i></span>
            <div>
                <h5 class="mb-0 fw-bold">Audit Trail</h5>
                <div class="text-muted small">Every financial change — who did it, what changed (before &amp; after), and full details of anything deleted.</div>
            </div>
        </div></div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted">Module</label>
                <select name="module" class="form-select form-select-sm">
                    <option value="">All modules</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" @selected($module === $m)>{{ \Illuminate\Support\Str::title(str_replace('_',' ',$m)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">Action</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">All actions</option>
                    @foreach($actions as $a)
                        <option value="{{ $a }}" @selected($action === $a)>{{ ucfirst($a) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted">Search (ID / IP)</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Record ID or IP address…">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Apply</button>
                <a href="{{ route('logs.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- LOG LIST --}}
<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:35px">#</th>
                    <th style="width:180px">User</th>
                    <th style="width:110px">Action</th>
                    <th style="width:140px">Module / Record</th>
                    <th>Changes</th>
                    <th style="width:70px">IP</th>
                    <th style="width:150px">When</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                @php
                    $old = $log->old_values ? json_decode($log->old_values, true) : null;
                    $new = $log->new_values ? json_decode($log->new_values, true) : null;
                    $isDelete = $log->action === 'deleted';
                @endphp
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="avatar-initial rounded bg-label-info me-2">{{ strtoupper(substr($log->user->name ?? 'S',0,1)) }}</span>
                            <div>
                                <div class="fw-semibold small">{{ $log->user->name ?? 'System' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @php
                            $badge = match($log->action) {
                                'created' => 'success', 'updated' => 'info',
                                'deleted' => 'danger', 'archived' => 'warning',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-label-{{ $badge }}">{{ ucfirst($log->action) }}</span>
                    </td>
                    <td>
                        <div class="fw-semibold small">{{ \Illuminate\Support\Str::title(str_replace('_',' ',$log->model_name)) }}</div>
                        <span class="text-muted small">ID: #{{ $log->model_id }}</span>
                        @if($isDelete)
                            <span class="badge bg-label-danger ms-1">Deleted</span>
                        @endif
                    </td>
                    <td>
                        @if($isDelete)
                            <span class="badge bg-label-danger">Record removed — see full snapshot</span>
                        @elseif($old && $new)
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#logdiff-{{ $log->id }}">
                                <i class="icon-base ti tabler-arrows-left-right"></i> {{ count($new) }} field(s)
                            </button>
                        @else
                            <span class="text-muted small">{{ $new ? count($new).' field(s)' : '—' }}</span>
                        @endif
                        <div id="logdiff-{{ $log->id }}" class="collapse mt-2">
                            <div class="border rounded p-2 bg-light" style="max-height:220px;overflow:auto">
                            @foreach(($old ?? []) ? array_merge(array_keys($new ?: []), array_keys($old ?: [])) : array_keys($new ?: []) as $field)
                                @php $ov = $old[$field] ?? null; $nv = $new[$field] ?? null; @endphp
                                @if($ov != $nv)
                                <div class="small mb-1">
                                    <code class="text-primary">{{ $field }}</code>:
                                    @if($ov !== null)<span class="text-danger text-decoration-line-through">{{ is_scalar($ov)?$ov:json_encode($ov) }}</span>@endif
                                    @if($ov !== null && $nv !== null) → @endif
                                    @if($nv !== null || $ov === null)<span class="text-success">{{ is_scalar($nv)?$nv:json_encode($nv) }}</span>@endif
                                </div>
                                @endif
                            @endforeach
                            </div>
                        </div>
                    </td>
                    <td><span class="font-monospace small">{{ $log->ip_address }}</span></td>
                    <td>
                        <div class="small">{{ $log->created_at->format('d M Y') }}</div>
                        <div class="text-muted small">{{ $log->created_at->format('H:i:s') }}</div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No activity found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="card-footer">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
