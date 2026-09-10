@extends('backend.layouts.master')

@section('title', 'Data Backup')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
            "extendedTimeOut": "1000"
        };
        @if(session('success'))
            toastr.success("{{ session('success') }}", 'Success');
        @endif
        @if(session('error'))
            toastr.error("{{ session('error') }}", 'Error');
        @endif
        @if($errors->any())
            toastr.error("{{ $errors->first() }}", 'Validation Error');
        @endif
    });
</script>
@endsection

@section('content')
<div class="row">
    <div class="col-12 col-lg-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Data Backup</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('settings.backup.mysqldump') }}" class="btn btn-primary btn-sm" onclick="return confirm('Start a fresh full mysqldump backup and download it now?')">
                        <i class="icon-base ti tabler-download me-1"></i> Generate Manual Backup
                    </a>
                    <a href="{{ route('settings.backup.export') }}" class="btn btn-outline-primary btn-sm" onclick="return confirm('Download a fresh backup of the entire database now?')">
                        <i class="icon-base ti tabler-database me-1"></i> Export Database
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="alert alert-info d-flex" role="alert">
                    <i class="icon-base ti tabler-database me-2 mt-1"></i>
                    <div>
                        <div class="fw-semibold">Manual / Automatic Backup</div>
                        <small>Full <code>.sql</code> backups of all records are saved to <code>storage/app/backups/</code>. The system also creates one automatically every <strong>Sunday at 02:00</strong>. Use <strong>Export</strong> to create a fresh copy, or <strong>Download</strong> any listed backup.</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- IMPORT --}}
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Restore / Import Database</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.backup.import') }}" enctype="multipart/form-data"
                      onsubmit="return confirm('WARNING: Importing will overwrite the current database with the uploaded .sql file. This cannot be undone. Continue?')">
                    @csrf
                    <div class="row g-2 align-items-end">
                        <div class="col-md-8">
                            <input type="file" name="sql_file" class="form-control" accept=".sql,text/plain" required />
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="icon-base ti tabler-upload me-1"></i> Import / Restore
                            </button>
                        </div>
                    </div>
                    <small class="text-muted mt-2 d-block">Upload a <code>.sql</code> backup file previously exported from this system to restore it.</small>
                </form>
            </div>
        </div>

        {{-- RECENT BACKUPS --}}
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Saved Backups</h6>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Filename</th>
                            <th>Size</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $backup)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-monospace">{{ $backup->name }}</td>
                            <td>@php($bytes = $backup->size)@if($bytes >= 1048576){{ number_format($bytes / 1048576, 2) }} MB @else{{ number_format($bytes / 1024, 1) }} KB @endif</td>
                            <td>{{ $backup->modified ? \Carbon\Carbon::parse($backup->modified)->format('d M Y H:i') : '—' }}</td>
                            <td class="text-end">
                                <a href="{{ route('settings.backup.download', $backup->name) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="icon-base ti tabler-download"></i> Download
                                </a>
                                <form method="POST" action="{{ route('settings.backup.delete', $backup->name) }}"
                                      onsubmit="return confirm('Delete this backup file?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="icon-base ti tabler-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No saved backups yet. Click <strong>Export Database</strong> to create the first one.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
