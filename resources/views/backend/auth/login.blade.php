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
    <title>Login | Building Dreams</title> 
    <meta name="description" content="" />  
    <link rel="icon" type="image/x-icon" href="{{asset('assets/backend/assets/img/favicon/favicon.ico')}}" /> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ rawurlencode($fontFamily) }}:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('/assets/backend/assets/vendor/fonts/iconify-icons.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/css/core.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/backend/assets/css/demo.css')}}" /> 
    <!-- <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />  -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/@form-validation/form-validation.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/css/pages/page-auth.css')}}" /> 
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="{{asset('assets/backend/assets/vendor/libs/toastr/toastr.min.css')}}" />
    <script src="{{asset('assets/backend/assets/vendor/js/helpers.js')}}"></script>
    <script src="{{asset('assets/backend/assets/js/config.js')}}"></script>
</head>

<body> 
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">  
                        <h4 class="mb-1 text-center"> Building Dreams! 👋</h4>
                        <p class="mb-6 text-center">Please sign-in to your account and start the adventure</p>

                        <form id="formAuthentication" class="mb-4" action="{{route('getcredentials')}}" method="POST">
                            @csrf

                            @if($errors->any())
                                <p style="color:red">{{ $errors->first() }}</p>
                            @endif

                            <div class="mb-6 form-control-validation">
                                <label for="email" class="form-label">Email</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="Enter your email or username"
                                    autofocus />
                            </div>
                            <div class="mb-6 form-password-toggle form-control-validation">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input
                                        type="password"
                                        id="password"
                                        class="form-control"
                                        name="password"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                                </div>
                            </div>
                            <div class="my-8">
                                <div class="d-flex justify-content-between">
                                    <div class="form-check mb-0 ms-2">
                                        <input class="form-check-input" type="checkbox" id="remember-me" />
                                        <label class="form-check-label" for="remember-me"> Remember Me </label>
                                    </div>
                                    <a href="{{route('forgetpassword')}}">
                                        <p class="mb-0">Forgot Password?</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mb-6">
                                <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
                            </div>
                        </form> 
                    </div>
                </div>
                <!-- /Login -->
            </div>
        </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/theme.js  -->

    <script src="{{asset('assets/backend/assets/vendor/libs/jquery/jquery.js')}}"></script>

    <script src="{{asset('assets/backend/assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/node-waves/node-waves.js')}}"></script>

    <script src="{{asset('assets/backend/assets/vendor/libs/pickr/pickr.js')}}"></script>

    <script src="{{asset('assets/backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

    <script src="{{asset('assets/backend/assets/vendor/libs/hammer/hammer.js')}}"></script>

    <script src="{{asset('assets/backend/assets/vendor/libs/i18n/i18n.js')}}"></script>

    <script src="{{asset('assets/backend/assets/vendor/js/menu.js')}}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{asset('assets/backend/assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/backend/assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>

    <!-- Page JS -->
    <script src="{{asset('assets/backend/assets/js/pages-auth.js')}}"></script>

    <!-- Toastr -->
    <script src="{{asset('assets/backend/assets/vendor/libs/toastr/toastr.min.js')}}"></script>
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
            "extendedTimeOut": "1000"
        };
        $(function () {
            @if(session('status'))
                toastr.success("{{ session('status') }}", 'Success');
            @endif
            @if($errors->any())
                toastr.error("{{ $errors->first() }}", 'Error');
            @endif
            @if(session('error'))
                toastr.error("{{ session('error') }}", 'Error');
            @endif
        });
    </script>
    <script>
        if (window.Helpers && window.Helpers.initPasswordToggle) {
            window.Helpers.initPasswordToggle();
        }
    </script>
</body>

</html>