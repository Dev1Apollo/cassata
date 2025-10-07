<?php
$currentRoute = request()->route()->getName(); // Get the current route name
$routeName = request()->route()->getName();
$routeurl = request()->url();
?>
@foreach($menu as $item)
<?php
$isActive = false;
// $nice_name = str_acronym($item['name']);


// Check if the current route matches the parent menu item's route
if (isset($item['route_name']) && $item['route_name'] == $routeName) {
    $isActive = true;
}

// Check if any of the child menu items' routes match the current route
// foreach ($item['items'] as $submenu) {
//     // echo $submenu['route_name'];
//     // exit;
//     if (isset($submenu['route_name']) && $submenu['route_name'] != "" && route($submenu['route_name']) == $routeurl) {
//         $isActive = true;
//         break;
//     }
//     // Check if any of the sub-submenu items' routes match the current route
//     if (!empty($submenu['items'])) {
//         foreach ($submenu['items'] as $subsubmenu) {
//             if (isset($subsubmenu['route_name']) && $subsubmenu['route_name'] != "" && route($subsubmenu['route_name']) == $routeurl) {
//                 $isActive = true;
//                 break;
//             }
//         }
//     }
// }
foreach ($item['items'] as $submenu) {
    if (isset($submenu['route_name']) && !empty($submenu['route_name']) && route($submenu['route_name']) == $routeurl) {
        $isActive = true;
        break;
    }

    if (!empty($submenu['items'])) {
        foreach ($submenu['items'] as $subsubmenu) {
            if (isset($subsubmenu['route_name']) && !empty($subsubmenu['route_name']) && route($subsubmenu['route_name']) == $routeurl) {
                $isActive = true;
                break 2; // Break both loops immediately
            }
        }
    }
}
?>
<li class="nav-item dropdown {{ $isActive ? 'active' : '' }}">
    <?php
    // if ($item['name'] == "User Management") {
    //     if (auth()->user()->user_type == "super") {
    //         $displayName = $isActive ? "Tenant Management" : "TM"; // Show full name if active, acronym otherwise
    //     } else {
    //         $displayName = $isActive ? "User Management" : "UM"; // Show full name if active, acronym otherwise
    //     }
    // } elseif ($item['name'] == "ISO Management") {
    //     $displayName = $isActive ? "ISO Management" : "ISO"; // Show full name if active, acronym otherwise
    // } elseif ($item['name'] == "Testing and Assessment") {
    //     $displayName = $isActive ? "Testing and Assessment" : "TA"; // Show full name if active, acronym otherwise
    // } else {
    //     $displayName = $isActive ? $item['name'] : str_acronym($item['name']); // Show full name if active, acronym otherwise
    // } 
    if ($item['name'] == "User Management") {
        if (auth()->user()->user_type == "super") {
            $displayName = $isActive ? "Tenant Management" : "TM";
        } else {
            $displayName = $isActive ? "User Management" : "UM";
        }
    } elseif ($item['name'] == "ISO Management") {
        $displayName = $isActive ? "ISO Management" : "ISO";
    } elseif ($item['name'] == "Testing & Assessment") {
        $displayName = $isActive ? "Testing & Assessment" : "TA";  // Ensure this is correct
    } else {
        $displayName = $isActive ? $item['name'] : str_acronym($item['name']); // Ensure acronym function works properly
    }
    ?>
    <?php $nice_name = str_acronym($item['name']); ?>
    @if($nice_name !="Settings")

    <!-- <a data-nice_name="{{$nice_name}}" title="{{$item['name']}}" class="nav-link dropdown-toggle menuClick {{ (isset($item['route_name']) && $item['route_name'] == $routeName) ? 'active' : '' }}" href="{{ isset($item['route_name']) && $item['route_name'] != '' ? route($item['route_name']) : '#navbar-base' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false"> {{ $isActive ? 'true' : 'false' }} -->
    <a data-nice_name="{{$nice_name}}" title="{{$item['name']}}" class="nav-link dropdown-toggle menuClick {{ (isset($item['route_name']) && $item['route_name'] == $routeName) ? 'active' : '' }}" href="{{ isset($item['route_name']) && $item['route_name'] != '' ? route($item['route_name']) : '#navbar-base' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
        <span class="nav-link-icon d-md-none d-lg-inline-block">
            <?php echo $item['svg_icon']; ?>
        </span>
        <span class="nav-link-title">
            {{$displayName}}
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
@endforeach