<?php
$parentChildArray = buildParentChildArray($menu);
// dd($parentChildArray);
$currentRoute = request()->route()->getName(); // Get the current route name
$routeName = request()->route()->getName();
$routeurl = request()->url();
?>
@foreach($menu as $item)
<?php $isActive = false; ?>
@if(!empty($item['items']))
@php $sessions = explode(',',$item['permission_name']) @endphp
<?php
// Check if the current route matches the parent route
if (isset($item['route_name']) && $item['route_name'] === $currentRoute) {
    $isActive = true;
}

// Check if any child route matches the current route
if (!$isActive && isset($item['id']) && isParentActive($item['id'], $currentRoute, $parentChildArray)) {
    $isActive = true;
}

// Add the active class if needed
$activeClass = $isActive ? 'active' : '';
?>

<li class="nav-item dropdown {{ $activeClass }}">

    <?php $nice_name = str_acronym($item['name']); ?>
    @if($item['name'] == " User Management")
    @if(auth()->user()->user_type == "super")
    <?php $item['name'] =  "Tenant Management";
    $nice_name = "Tenant Management"; ?>
    @endif
    @elseif($item['name'] == "ISO Management")
    <?php $item['name'] =  "ISO Management"; ?>
    <?php $nice_name = "ISO"; ?>
    @else
    <?php $nice_name = str_acronym($item['name']); ?>
    @endif

    @if($nice_name !="Settings")
    <!-- <a data-nice_name="{{$nice_name}}" title="{{$item['name']}}" class="nav-link dropdown-toggle menuClick {{ (isset($item['route_name']) && $item['route_name'] == $routeName) ? 'active' : '' }}" href="{{ isset($item['route_name']) && $item['route_name'] != '' ? route($item['route_name']) : '#navbar-base' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false"> -->
    <a data-nice_name="{{$nice_name}}" title="{{$item['name']}}" class="nav-link dropdown-toggle menuClick {{ (isset($item['route_name']) && $item['route_name'] == $routeName) ? 'active' : '' }}" href="{{ isset($item['route_name']) && $item['route_name'] != '' ? route($item['route_name']) : '#navbar-base' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
        <span class="nav-link-icon d-md-none d-lg-inline-block">
            <?php echo $item['svg_icon']; ?>
        </span>
        <span class="nav-link-title">
            {{$nice_name}}
        </span>
    </a>
    <div class="dropdown-menu">
        <div class="dropdown-menu-columns">
            <div class="dropdown-menu-column">
                @foreach($item['items'] as $submenu)
                <div class="dropend">
                    <a @if(!empty($submenu['items'])) class="dropdown-item dropdown-toggle 1" href="javascript:;" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false" @else class="dropdown-item {{ (route($submenu['route_name']) == $routeurl) ? 'active' : '' }}" @if(!empty($submenu['route_name'])) href="{{route($submenu['route_name'])}}" @else href="javascript:;" @endif @endif>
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
                        <a href="{{$menu_url}}" class="dropdown-item 1 {{ ($menu_url == $routeurl) ? 'active' : '' }} ">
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
</li>
@endif
@endforeach