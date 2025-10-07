<header class="navbar-expand-md sticky-top">
    <div class="collapse navbar-collapse" id="navbar-menu">
        <div class="navbar">
            <div class="container-fluid">
                <ul class="navbar-nav items">
                    <li class="nav-item {{ Route::is('user.dashboard') ? 'active' : '' }} @if(\Session::has('active') && \Session::get('active')==" home") active @endif">
                        <a class="nav-link" href="{{ route('user.dashboard') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <!-- Download SVG icon from http://tabler-icons.io/i/home -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                </svg>
                            </span>
                            <span class="nav-link-title">
                                Home
                            </span>
                        </a>
                    </li>
                    @include('user.layouts.submenu')
                    @if(!empty($tenant_departments))
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:;" data-bs-toggle="modal" data-bs-target="#UpdateDeptModal">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                            </span>
                            <span class="nav-link-title blink" style="color:red;">
                                {{ __('Update Department') }}
                            </span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</header>

<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 1000;
        /* Ensures the menu stays on top of other content */
    }

    .navbar-nav .nav-item {
        margin-bottom: 0;
        /* Remove default margin-bottom to decrease gap */
    }

    .navbar-nav .nav-item:last-child {
        margin-bottom: 0;
        /* Ensure the last item has no extra margin */
    }
</style>