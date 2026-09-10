<!doctype html>
<html
  lang="en"
  class="layout-wide customizer-hide"
  data-bs-theme="{{ $appSettings['theme_mode'] ?? 'light' }}">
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
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Verify Login OTP | Building Dreams</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('assets/backend/assets/img/favicon/favicon.ico')}}" />

    <!-- Fonts -->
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

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/css/pages/page-auth.css')}}" />

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/toastr/toastr.min.css')}}" />

    <!-- Helpers -->
    <script src="{{asset('assets/backend/assets/vendor/js/helpers.js')}}"></script>
    <script src="{{asset('assets/backend/assets/js/config.js')}}"></script>
  </head>

  <body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-basic px-6">
      <div class="authentication-inner py-6">
        <!-- Two Factor -->
        <div class="card">
          <div class="card-body">
            <h4 class="mb-1 text-center">Two Factor Verification 🔐</h4>
            <p class="text-center mb-2">
              We sent a 6-digit verification code to your email address.
            </p>

            <form id="twofactorForm" method="POST" action="{{route('twofactor.verify')}}">
                @csrf
                <div class="mb-6 form-control-validation">
                    <label for="otp" class="form-label">Verification Code</label>
                    <input
                        type="text"
                        class="form-control"
                        id="otp"
                        name="otp"
                        placeholder="Enter 6-digit code"
                        maxlength="6"
                        autofocus
                        required />
                </div>
                <button class="btn btn-primary d-grid w-100 mb-6" type="submit">Verify</button>
                <div class="text-center">
                    <a href="{{route('logout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="icon-base ti tabler-logout me-1"></i> Cancel and Logout
                    </a>
                </div>
            </form>
            <form id="logout-form" method="POST" action="{{route('logout')}}" class="d-none">
                @csrf
            </form>
          </div>
        </div>
        <!-- /Two Factor -->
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

    <!-- Vendors JS -->
    <script src="{{asset('assets/backend/assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>

    <!-- Page JS -->
    <script src="{{asset('assets/backend/assets/js/pages-auth.js')}}"></script>

    <!-- Toastr -->
    <script src="{{asset('assets/backend/assets/vendor/libs/toastr/toastr.min.js')}}"></script>
    <script>
        @if($errors->any())
            toastr.error("{{ $errors->first() }}", 'Error');
        @endif
        @if(session('status'))
            toastr.success("{{ session('status') }}", 'Success');
        @endif
    </script>
  </body>
</html>
