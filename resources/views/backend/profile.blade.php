@extends('backend.layouts.master')

@section('title', 'Edit Profile')

@section('content')

<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "4000",
        "extendedTimeOut": "1000"
    };
    $(document).ready(function () {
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

<div class="row justify-content-center">
    <div class="col-12 col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Profile</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar avatar-xl me-3">
                        @if(Auth::user()->image)
                            <img src="{{ asset(Auth::user()->image) }}" alt="Profile" class="rounded-circle" width="80" height="80" style="object-fit: cover;" />
                        @else
                            <img src="{{ asset('assets/backend/assets/img/avatars/1.png') }}" alt="Profile" class="rounded-circle" width="80" height="80" style="object-fit: cover;" />
                        @endif
                    </div>
                    <div>
                        <h5 class="mb-0">{{ Auth::user()->name }}</h5>
                        <small class="text-body-secondary">{{ Auth::user()->email }}</small>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email }}" required />
                        </div>
                        <div class="col-md-12">
                            <label class="form-label" for="image">Profile Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" />
                        </div>
                    </div>

                    <hr class="my-4" />
                    <h6 class="mb-3">Change Password (optional)</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="new_password">New Password</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" name="new_password" />
                            @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="new_password_confirmation">Confirm New Password</label>
                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" />
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
