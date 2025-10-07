<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{$title}} - {{env('APP_NAME')}}</title>
    <!-- CSS files -->
    <link href="{{asset('assets/dist/css/tabler.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/tabler-flags.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/tabler-payments.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/tabler-vendors.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/demo.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/custom.css')}}" rel="stylesheet" />
    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
    </style>
</head>

<body class=" d-flex flex-column">
    <div class="loading" style="display: none;"></div>
    <script src="{{asset('assets/dist/js/demo-theme.min.js')}}"></script>
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <a href="." class="navbar-brand navbar-brand-autodark">
                    <img src="{{asset('assets/logo_login.png')}}" width="110" height="32" alt="{{env('APP_NAME')}}" class="navbar-brand-image-login" />
                </a>
            </div>
            @include('user.partials.flash')
            <form id="VerifyForm" class="card card-md" action="javascript:;" method="post" autocomplete="off"> @csrf
                <div class="card-body">
                    <input type="hidden" name="user" value="{{$userid}}">
                    <h2 class="card-title text-center mb-4">{{ __('Reset Password') }}</h2>
                    <p class="text-secondary mb-4">{{ __('Please reset password to login in your account') }}</p>
                    <div class="mb-3">
                        <label class="form-label">{{ __('New Password') }}</label>
                        <div class="input-group">
                            <input id="password" name="password" type="password" class="form-control" placeholder="{{ __('Enter Password') }}" autocomplete="off" oncopy="return false" onpaste="return false" oncut="return false">
                            <span class="input-group-text" id="togglePassword">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('Confirm Password') }}</label>
                        <div class="input-group">
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="{{ __('Enter Confirm Password') }}" autocomplete="off" oncopy="return false" onpaste="return false" oncut="return false">
                            <span class="input-group-text" id="toggleConfirmPassword">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ __('Submit') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="{{asset('assets/dist/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/tabler.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/demo.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/custom.js')}}"></script>
    <script type="text/javascript">
        $("#VerifyForm").submit(function(e) {
            e.preventDefault();
            var ajaxUrl = '{{ route("user.resetPasswordUpdate") }}';
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const togglePassword = document.getElementById("togglePassword");
            const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
            const passwordField = document.getElementById("password");
            const confirmPasswordField = document.getElementById("password_confirmation");

            togglePassword.addEventListener("click", function() {
                // Toggle password visibility
                const type = passwordField.type === "password" ? "text" : "password";
                passwordField.type = type;

                // Toggle the icon (you can change the icon if needed)
                this.innerHTML = type === "password" ?
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>' :
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye-off"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" /><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" /><path d="M3 3l18 18" /></svg>';
            });

            toggleConfirmPassword.addEventListener("click", function() {
                // Toggle confirm password visibility
                const type = confirmPasswordField.type === "password" ? "text" : "password";
                confirmPasswordField.type = type;

                // Toggle the icon (you can change the icon if needed)
                this.innerHTML = type === "password" ?
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>' :
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye-off"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" /><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" /><path d="M3 3l18 18" /></svg>';
            });
        });
        document.addEventListener('keydown', function(e) {
            if (
                e.key === 'F12' ||
                (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) ||
                (e.ctrlKey && e.shiftKey && (e.key === 'i' || e.key === 'j' || e.key === 'c')) ||
                (e.ctrlKey && e.key === 'u') ||
                (e.ctrlKey && e.key === 'U')
            ) {
                e.preventDefault();
            }
        });
        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
        });
    </script>
</body>

</html>