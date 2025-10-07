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
            <div class="card card-md">
                <div class="card-body">
                    @include('user.partials.flash')
                    <h2 class="h2 text-center mb-4">{{ __('Forgot Password') }}</h2>
                    <form id="Forgotform" action="javascript:;" method="post" autocomplete="off"> @csrf
                        <div class="mb-3">
                            <label class="form-label required">{{ __('Username') }}</label>
                            <input name="username" type="text" class="form-control" placeholder="{{ __('Enter Username') }}" autocomplete="off" required>
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="{{asset('assets/dist/js/jquery.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/tabler.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/demo.min.js')}}"></script>
    <script src="{{asset('assets/dist/js/custom.js')}}"></script>
    <script type="text/javascript">
        $("#Forgotform").submit(function(e) {
            e.preventDefault();
            var ajaxUrl = '{{ route("user.sendResetPasswordLink") }}';
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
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