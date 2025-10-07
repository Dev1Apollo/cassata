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

        .invalid-feedback {
            display: block;
            font-size: 0.875rem;
            /* Adjust font size */
            color: #dc3545;
            /* Red color for errors */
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
                    <img src="{{asset('assets/logo.jpeg')}}" width="110" height="32" alt="{{env('APP_NAME')}}" class="navbar-brand-image" />
                </a>
            </div>
            <div class="card card-md">
                <div class="card-body">
                    @include('user.partials.flash')
                    @if(isset($_GET['screen']) && $_GET['screen']=="verification" && isset($_GET['user']))
                    @include('user.two_step_verification')
                    @else
                    <h2 class="h2 text-center mb-4">{{ __('Login to your account') }}</h2>
                    <form id="LoginForm" action="javascript:;" method="post" autocomplete="off"> @csrf
                        <div class="mb-3">
                            <label class="form-label">{{ __('Username') }}</label>
                            <input name="username" type="text" class="form-control" placeholder="{{ __('Enter Username') }}" autocomplete="off" required>
                        </div>
                        <!-- <div class="mb-3">
                                    <label class="form-label">
                                        {{ __('Password') }}
                                        <span class="form-label-description">
                                            <a href="{{route('user.forgotPassword')}}">{{ __('Forgot Password?') }}</a>
                                        </span>
                                    </label>
                                    <input name="password" type="password" class="form-control"  placeholder="{{ __('Enter Password') }}" autocomplete="off" required>
                                </div> -->
                        <div class="mb-3 position-relative">
                            <label class="form-label">
                                {{ __('Password') }}
                            </label>
                            <div class="input-group">
                                <input id="passwordField" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('Enter Password') }}" autocomplete="off" required oncopy="return false" onpaste="return false" oncut="return false" />
                                <span class="input-group-text" onclick="togglePasswordVisibility()" style="cursor: pointer;">
                                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                    <svg id="eyeOffIcon" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye-off">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                        <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                                        <path d="M3 3l18 18" />
                                    </svg>
                                </span>
                            </div>

                            <!-- Display error message below input field -->
                            @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <!-- <label class="form-check">
                                        <input type="checkbox" class="form-check-input"/>
                                        <span class="form-check-label">{{ __('Remember me on this device') }}</span>
                                    </label> -->
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100">Sign in</button>
                        </div>
                        <div class="mb-3">
                            <span class="form-label-description">
                                <a href="{{route('user.forgotPassword')}}">{{ __('Forgot Password?') }}</a>
                            </span>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="{{asset('assets/dist/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/tabler.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/demo.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/custom.js')}}"></script>
    <script>
        function togglePasswordVisibility() {
            const passwordField = document.getElementById("passwordField");
            const eyeIcon = document.getElementById("eyeIcon");
            const eyeOffIcon = document.getElementById("eyeOffIcon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.style.display = "none";
                eyeOffIcon.style.display = "inline-block";
            } else {
                passwordField.type = "password";
                eyeIcon.style.display = "inline-block";
                eyeOffIcon.style.display = "none";
            }
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var inputs = document.querySelectorAll('[data-code-input]');
            // Attach an event listener to each input element
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].addEventListener('input', function(e) {
                    // If the input field has a character, and there is a next input field, focus it
                    if (e.target.value.length === e.target.maxLength && i + 1 < inputs.length) {
                        inputs[i + 1].focus();
                    }
                });
                inputs[i].addEventListener('keydown', function(e) {
                    // If the input field is empty and the keyCode for Backspace (8) is detected, and there is a previous input field, focus it
                    if (e.target.value.length === 0 && e.keyCode === 8 && i > 0) {
                        inputs[i - 1].focus();
                    }
                });
            }
        });
    </script>
    <script type="text/javascript">
        $("#LoginForm").submit(function(e) {
            e.preventDefault();
            var ajaxUrl = '{{ route("user.signin") }}';
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });

        $("#TwoStepVerifyForm").submit(function(e) {
            e.preventDefault();
            var ajaxUrl = '{{ route("user.two_step_verification") }}';
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    </script>
</body>

</html>