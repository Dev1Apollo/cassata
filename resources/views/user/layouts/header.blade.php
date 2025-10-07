<header class="navbar navbar-expand-md d-print-none">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
            <a href="{{url('/user/dashboard')}}">
                <img src="{{asset('assets/logo.png')}}" width="110" height="32" alt="{{env('APP_NAME')}}" class="navbar-brand-image">
            </a>
        </h1>
        <div class="navbar-nav flex-row order-md-last">
            <div class="nav-item d-none d-md-flex me-3">
                <div class="btn-list">
                </div>
            </div>
            <div class="d-none d-md-flex">
                <!-- Download SVG icon from http://tabler-icons.io/i/moon -->
                <!-- <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip"
                    data-bs-placement="bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                    </svg>
                </a> -->
                <!-- Download SVG icon from http://tabler-icons.io/i/sun -->
                <!-- <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip"
                    data-bs-placement="bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                    </svg>
                </a> -->

                <a href="#" class="nav-link px-0" title="Help" data-bs-toggle="modal" data-bs-target="#helpModal">
                    <!-- New SVG Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-help-triangle">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 16v.01" />
                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                        <path d="M12 13a2 2 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483" />
                    </svg>
                </a>
                @if(isset(auth()->user()->user_type) && (auth()->user()->user_type != 'super' && auth()->user()->user_type != "vendor"))
                <a href="{{ route('user.support.supportlist') }}" class="nav-link px-0" title="Support">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-headset">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 14v-3a8 8 0 1 1 16 0v3" />
                        <path d="M18 19c0 1.657 -2.686 3 -6 3" />
                        <path d="M4 14a2 2 0 0 1 2 -2h1a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-3z" />
                        <path d="M15 14a2 2 0 0 1 2 -2h1a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-3z" />
                    </svg>
                </a>
                @endif
                @if(auth()->user()->user_type != "vendor")
                <div class="nav-item dropdown d-none d-md-flex me-3">
                    <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="Show notifications">
                        <!-- Download SVG icon from http://tabler-icons.io/i/bell -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                            <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                        </svg>
                        @if(!empty($notifications))
                        <span class="badge bg-red"></span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Notifications</h3>
                            </div>
                            <div class="list-group list-group-flush list-group-hoverable">

                                @if(!empty($notifications))
                                @foreach($notifications as $notification)
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto"><span class="status-dot status-dot-animated bg-green d-block"></span></div>
                                        <div class="col text-truncate">
                                            <div class="d-block text-secondary text-truncate mt-n1" style="text-transform: none;">
                                                {{ ucfirst($notification['notification_text'])}}
                                            </div>
                                            <a href="{{url($notification['redirect_uri'])}}" class="text-body d-block">Tap to view details</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <div class="col-auto"><span class="status-dot status-dot-animated bg-green d-block"></span></div>
                                        <div class="col text-truncate">
                                            <div class="d-block text-secondary text-truncate mt-n1">
                                                (none)
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @foreach($menu as $item)
            @if(!empty($item['items']))
            @php $sessions = explode(',',$item['permission_name']) @endphp
            <li class="nav-item dropdown">
                <?php $nice_name = str_acronym($item['name']); ?>


                @if($nice_name =="Settings")
                @if(isset(auth()->user()->user_type) && auth()->user()->user_type == 'tenant_master')
                <a data-nice_name="{{$nice_name}}" title="{{$item['name']}}" class="nav-link dropdown-toggle menuClick" href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <?php echo $item['svg_icon']; ?>
                    </span>
                    <span class="nav-link-title">
                        <!-- {{$nice_name}} -->
                    </span>
                </a>
                <div class="dropdown-menu">
                    <div class="dropdown-menu-columns">
                        <div class="dropdown-menu-column">
                            @foreach($item['items'] as $submenu)
                            <div class="dropend">
                                <a @if(!empty($submenu['items'])) class="dropdown-item dropdown-toggle" href="javascript:;" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false" @else class="dropdown-item" @if(!empty($submenu['route_name'])) href="{{route($submenu['route_name'])}}" @else href="javascript:;" @endif @endif>
                                    {{$submenu['name']}}
                                </a>
                                @if(!empty($submenu['items']))
                                <div class="dropdown-menu">
                                    @foreach($submenu['items'] as $subsubmenu)
                                    @if(in_array($subsubmenu['permission_name'], $user_permissions))
                                    @php $menu_url = "javascript:;"; @endphp
                                    @if(!empty($subsubmenu['route_name']))
                                    @php $menu_url = route($subsubmenu['route_name']); @endphp
                                    @endif

                                    <a href="{{$menu_url}}" class="dropdown-item">
                                        {{$subsubmenu['name']}}
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
                @endif
            </li>
            @endif
            @endforeach

            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background-image: url({{ auth()->user()->profile_photo != 'user.jpg' ? asset('assets/' . auth()->user()->profile_photo) : asset('assets/user.png') }});background-size: contain;"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{auth()->user()->name}}</div>
                        <!-- <div class="mt-1 small text-secondary">UI Designer</div> -->
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{route('user.settings')}}" class="dropdown-item">{{ __('Profile Settings') }}</a>
                    <a href="{{route('user.logout')}}" class="dropdown-item">{{ __('Logout') }}</a>
                </div>
            </div>
        </div>
    </div>
</header>
@include('user.layouts.menu')