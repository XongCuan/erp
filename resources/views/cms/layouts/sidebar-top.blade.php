@php
    $menu = config('cms.sidebar_left', []);
    $logo = utilities()->getSetting('site_logo');
    function routeName($route_name, $param) {
        return $route_name ? route($route_name, $param) : '#';
    }
@endphp

<!-- Header -->
<header class="navbar navbar-expand-md navbar-light d-print-none">
    <div class="container-fluid">
        <div class="d-flex align-items-center w-100">
            <!-- Logo -->
            <div class="navbar-brand">
                <a href="{{ route('cms.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                    {{-- <img src="{{ asset($logo) }}" width="100px" height="auto" alt="Logo site" class="me-2"> --}}
                    <h2 class="mb-0 text-dark">Admin</h2>
                </a>
            </div>
        
            <!-- Title Center -->
            <div class="flex-grow-1 text-center">
                <h2 class="mb-0" style="font-size: 26px; font-weight: 500; text-shadow: 0 1px 0 #ccc, 0 2px 0 #c9c9c9, 0 3px 0 #bbb, 0 4px 0 #b9b9b9, 0 5px 0 #aaa, 0 6px 1px rgba(0, 0, 0, .1), 0 0 5px rgba(0, 0, 0, .1), 0 1px 3px rgba(0, 0, 0, .3), 0 3px 5px rgba(0, 0, 0, .2), 0 5px 10px rgba(0, 0, 0, .25), 0 10px 10px rgba(0, 0, 0, .2), 0 20px 20px rgba(0, 0, 0, .15); color: red;">
                    HỆ THỐNG QUẢN LÝ
                </h2>
            </div>
            
            <!-- User Profile -->
            <div class="navbar-nav flex-row">
                @include('cms.layouts.partials.account')
            </div>
        </div>
    </div>
</header>

<!-- Horizontal Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark d-print-none p-0" style="background-color: #0165fe;">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
            aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar-menu">
            <ul class="navbar-nav me-auto">
                @foreach ($menu as $item)
                    @if(
                        get_auth_admin()->checkEmptyRouteNameAccessOrSuperAdmin($item['route_name'], false, false)
                        || get_auth_admin()->checkRouteNamesAccess(array_column($item['sub'] ?? [], 'route_name'))
                    )
                        <li @class(['nav-item', 'dropdown' => count($item['sub']) > 0])>
                            <a @class([
                                'nav-link', 'dropdown-toggle' => count($item['sub']) > 0
                            ])
                                href="{{ routeName($item['route_name'], $item['param'] ?? []) }}" 
                                @if(count($item['sub'])) 
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                @endif
                                style="color: white; padding: 0 1rem;"
                            >
                                <span class="me-1">
                                    {!! __($item['icon']) !!}
                                </span>
                                <span>@lang($item['title'])</span>
                            </a>
                            @if (count($item['sub']))
                                <ul class="dropdown-menu cms-dropdown-menu">
                                    @foreach ($item['sub'] as $subItem)
                                        @accessroute($subItem['route_name'])
                                            <li>
                                                <a class="dropdown-item" href="{{ routeName($subItem['route_name'], $subItem['param'] ?? []) }}">
                                                    <span class="me-1">
                                                        {!! __($subItem['icon']) !!}
                                                    </span>
                                                    <span>@lang($subItem['title'])</span>
                                                </a>
                                            </li>
                                        @endaccessroute
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</nav>
