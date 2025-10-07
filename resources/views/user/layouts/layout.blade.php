<!DOCTYPE HTML>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{$title}} - {{env('APP_NAME')}}</title>
    <link rel="icon" type="image/x-icon" href="{{asset('assets/favicon.jpeg')}}">
    @include('user.layouts.styles')
</head>

<body>
    <marquee style="background: linear-gradient(90deg, #FFCDD2, #FFE0B2, #FFF9C4, #C8E6C9, #BBDEFB, #D1C4E9, #F8BBD0); color: black;" class="white black-text">
        <span>Welcome {{auth()->user()->name}}</span>
    </marquee>
    <div class="loading" style="display: none;"></div>
    <script src="{{asset('assets/dist/js/demo-theme.min.js')}}"></script>
    <div class="page">
        @include('user.layouts.header')
        <div class="page-wrapper">
            @yield('content')
            @include('user.layouts.footer')
        </div>
        @include('user.layouts.modals')
        @include('user.layouts.scripts')
    </div>
</body>
<script>
    let timeout;

    function resetSession() {
        // alert("hi");
        // fetch("{{ route('session.refresh') }}"); // 👈 Route to refresh session
        console.log("resetSession() is being called!"); // Debugging log
        fetch("{{ route('session.refresh') }}")
            .then(response => response.json())
            .then(data => console.log("Server Response:", data)) // Log server response
            .catch(error => console.error('Fetch Error:', error));
    }

    function activityDetected() {
        // console.log("Activity detected, resetting timeout"); // Debugging log
        // clearTimeout(timeout);
        // timeout = setTimeout(resetSession, 9 * 60 * 1000); // Reset session just before 10 minutes
        console.log("Activity detected, resetting timeout"); // Debugging log
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            console.log("Timeout reached, calling resetSession()");
            resetSession();
        }, 10 * 1000); // Change timeout to 10 seconds for testing
    }

    document.addEventListener("mousemove", activityDetected);
    document.addEventListener("keypress", activityDetected);
</script>


</html>