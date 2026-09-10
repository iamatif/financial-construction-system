<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-bs-theme="{{ $appSettings['theme_mode'] ?? 'light' }}">
  <head>
    @php $fontFamily = $appSettings['font_family'] ?? 'Montserrat'; $primaryColor = $appSettings['primary_color'] ?? '#696cff'; @endphp
    <style>
        :root, [data-bs-theme="light"], [data-bs-theme="dark"] {
            --bs-primary: {{ $primaryColor }};
            --bs-body-font-family: "{{ $fontFamily }}", sans-serif;
            --bs-font-sans-serif: "{{ $fontFamily }}", sans-serif;
        }
        body, .app-brand-text { font-family: "{{ $fontFamily }}", sans-serif !important; }
    </style>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Reset Password | Building Dreams</title>
    <meta name="description" content="" />

    <link rel="icon" type="image/x-icon" href="{{asset('assets/backend/assets/img/favicon/favicon.ico')}}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ rawurlencode($fontFamily) }}:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/fonts/iconify-icons.css')}}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/node-waves/node-waves.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/pickr/pickr-themes.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/css/core.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/backend/assets/css/demo.css')}}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/toastr/toastr.min.css')}}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/css/pages/page-auth.css')}}" />

    <!-- Helpers -->
    <script src="{{asset('assets/backend/assets/vendor/js/helpers.js')}}"></script>
    <script src="{{asset('assets/backend/assets/js/config.js')}}"></script>
  </head>

  <body>
    <!-- Content -->
    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6">
          <div class="card">
            <div class="card-body">

              @if(isset($token) && $token)
                {{-- STAGE 2: RESET PASSWORD --}}
                <h4 class="mb-1 text-center">Reset Password 🔒</h4>
                <p class="mb-6 text-center">
                  <span class="fw-medium">Enter your email and a new password below</span>
                </p>

                <form id="resetPasswordForm" method="POST" action="{{ route('password.update') }}">
                  @csrf
                  <input type="hidden" name="token" value="{{ $token }}" />

                  <div class="mb-6 form-control-validation">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Enter your registered email" required autofocus />
                    @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                  </div>

                  <div class="mb-6 form-password-toggle form-control-validation">
                    <label class="form-label" for="password">New Password</label>
                    <div class="input-group input-group-merge">
                      <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" required />
                      <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                    </div>
                    @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                  </div>

                  <div class="mb-6 form-password-toggle form-control-validation">
                    <label class="form-label" for="confirm-password">Confirm Password</label>
                    <div class="input-group input-group-merge">
                      <input type="password" id="confirm-password" class="form-control" name="password_confirmation" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" required />
                      <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-primary d-grid w-100 mb-6">Set New Password</button>
                  <div class="text-center">
                    <a href="{{ route('login') }}" class="d-flex justify-content-center">
                      <i class="icon-base ti tabler-chevron-left scaleX-n1-rtl me-1_5"></i>
                      Back to login
                    </a>
                  </div>
                </form>
              @else
                {{-- STAGE 1: REQUEST RESET LINK (email) --}}
                <h4 class="mb-1 text-center">Forgot Password 🔒</h4>
                <p class="mb-6 text-center">
                  <span class="fw-medium">Enter your email and we'll send you a reset link</span>
                </p>

                <form id="forgotPasswordForm" method="POST" action="{{ route('password.email') }}">
                  @csrf
                  <div class="mb-6 form-control-validation">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Enter your registered email" required autofocus />
                    @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                  </div>
                  <button type="submit" class="btn btn-primary d-grid w-100 mb-6">Send Reset Link</button>
                  <div class="text-center">
                    <a href="{{ route('login') }}" class="d-flex justify-content-center">
                      <i class="icon-base ti tabler-chevron-left scaleX-n1-rtl me-1_5"></i>
                      Back to login
                    </a>
                  </div>
                </form>
              @endif

            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- / Content -->

    <!-- Core JS -->
    <script src="{{asset('assets/backend/assets/vendor/libs/jquery/jquery.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/node-waves/node-waves.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/pickr/pickr.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/hammer/hammer.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/i18n/i18n.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/js/menu.js')}}"></script>

    <!-- Toastr JS -->
    <script src="{{asset('assets/backend/assets/vendor/libs/toastr/toastr.min.js')}}"></script>

    <script>
      @if(session('status'))
        toastr.success("{{ session('status') }}", 'Success');
      @endif
      @if($errors->any())
        toastr.error("{{ $errors->first() }}", 'Error');
      @endif
    </script>

    <script>
      if (window.Helpers && window.Helpers.initPasswordToggle) {
        window.Helpers.initPasswordToggle();
      }
    </script>
  </body>
</html>
