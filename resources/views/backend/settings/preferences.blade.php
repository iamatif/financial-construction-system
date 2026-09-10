@extends('backend.layouts.master')

@section('title', 'System Preferences')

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
        @if($errors->any())
            toastr.error("{{ $errors->first() }}", 'Validation Error');
        @endif
    });
</script>
@endsection

@section('content')

<div class="row">
    <div class="col-12 col-lg-12">
        <form method="POST" action="{{ route('settings.preferences.update') }}">
            @csrf

            {{-- GENERAL --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">General</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="company_name">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" value="{{ $settings['company_name'] ?? $defaults['company_name'] }}" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="currency">Currency Symbol</label>
                            <input type="text" class="form-control" id="currency" name="currency" value="{{ $settings['currency'] ?? $defaults['currency'] }}" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="timezone">Timezone</label>
                            <input type="text" class="form-control" id="timezone" name="timezone" value="{{ $settings['timezone'] ?? $defaults['timezone'] }}" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="default_work_category">Default Work Category</label>
                            <input type="text" class="form-control" id="default_work_category" name="default_work_category" value="{{ $settings['default_work_category'] ?? $defaults['default_work_category'] }}" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="low_balance_threshold">Low Balance Threshold</label>
                            <input type="number" step="0.01" class="form-control" id="low_balance_threshold" name="low_balance_threshold" value="{{ $settings['low_balance_threshold'] ?? $defaults['low_balance_threshold'] }}" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- APPEARANCE --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Appearance</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="theme_mode">Theme Mode</label>
                            <select class="form-select" id="theme_mode" name="theme_mode">
                                <option value="light" {{ ($settings['theme_mode'] ?? $defaults['theme_mode']) === 'light' ? 'selected' : '' }}>Light</option>
                                <option value="dark" {{ ($settings['theme_mode'] ?? $defaults['theme_mode']) === 'dark' ? 'selected' : '' }}>Dark</option>
                                <option value="system" {{ ($settings['theme_mode'] ?? $defaults['theme_mode']) === 'system' ? 'selected' : '' }}>System</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="sidebar_theme">Sidebar Theme</label>
                            <select class="form-select" id="sidebar_theme" name="sidebar_theme">
                                <option value="dark" {{ ($settings['sidebar_theme'] ?? $defaults['sidebar_theme']) === 'dark' ? 'selected' : '' }}>Dark</option>
                                <option value="light" {{ ($settings['sidebar_theme'] ?? $defaults['sidebar_theme']) === 'light' ? 'selected' : '' }}>Light</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="primary_color">Primary / Theme Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="primary_color_picker" value="{{ $settings['primary_color'] ?? $defaults['primary_color'] }}" style="width: 46px;" />
                                <input type="text" class="form-control" id="primary_color" name="primary_color" value="{{ $settings['primary_color'] ?? $defaults['primary_color'] }}" />
                            </div>
                            <div class="form-text">Accent color used across buttons and highlights.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="font_family">Font Family</label>
                            <select class="form-select" id="font_family" name="font_family">
                                @foreach(['Montserrat', 'Inter', 'Nunito', 'Poppins', 'Public Sans', 'Roboto', 'Open Sans'] as $font)
                                    <option value="{{ $font }}" {{ ($settings['font_family'] ?? $defaults['font_family']) === $font ? 'selected' : '' }}>{{ $font }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECURITY --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Security</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="two_factor_enabled" name="two_factor_enabled" value="1"
                                       {{ ($settings['two_factor_enabled'] ?? $defaults['two_factor_enabled']) ? 'checked' : '' }} />
                                <label class="form-check-label" for="two_factor_enabled">Two-Factor Authentication (2FA)</label>
                                <div class="form-text">Require an email OTP code during login.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="session_timeout">Session Timeout (minutes)</label>
                            <input type="number" min="0" step="1" class="form-control" id="session_timeout" name="session_timeout"
                                   value="{{ $settings['session_timeout'] ?? $defaults['session_timeout'] }}" />
                            <div class="form-text">Auto logout after inactivity. 0 = never.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <button type="submit" class="btn btn-primary">Save Preferences</button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    const picker = document.getElementById('primary_color_picker');
    const text = document.getElementById('primary_color');
    if (picker && text) {
        picker.addEventListener('input', function () { text.value = this.value; });
    }
</script>
@endsection
