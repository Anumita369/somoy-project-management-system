<!DOCTYPE html>
<html dir="{{ __('language.direction') }}" lang="{{ __('language.code') }}">
<head>
    @include('global::sections.header')
    <style>
        .header .logo {
            width: 250px;
            height: 62px;
        }
        .header .logo a {
            display: block;
            width: 100%;
            height: 100%;
            background-size: contain !important;
            background-repeat: no-repeat !important;
            background-position: left center !important;
        }
        .somoyUserManagementLink {
            align-items: center;
            display: inline-flex;
            gap: 6px;
            margin: 0 14px;
            white-space: nowrap;
        }
        @media (max-width: 600px) {
            .header .logo {
                width: 190px;
                height: 52px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="" hx-ext="preload" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>
    @include('global::sections.appAnnouncement')
    <div class="mainwrapper menu{{ session("menuState") ?? "closed" }}">
        <div class="header">
            <div class="headerinner">
                <a class="btnmenu" href="javascript:void(0);"></a>
                <a class="barmenu" href="javascript:void(0);">
                    <span class="fa fa-bars"></span>
                </a>
                <div class="logo">
                    <a href="{{ BASE_URL }}" style="background-image: url('{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png')" aria-label="সময় Project Management">&nbsp;</a>
                </div>
                @if (\Leantime\Domain\Auth\Models\Roles::isAtLeast(session('userdata.role'), \Leantime\Domain\Auth\Models\Roles::$admin))
                    <a class="somoyUserManagementLink" href="{{ BASE_URL }}/users/showAll" title="User Management">
                        <span class="fa-solid fa-users" aria-hidden="true"></span>
                        <span>User Management</span>
                    </a>
                @endif
                @include('menu::headMenu')
            </div>
        </div>
        <div class="overlay" style="position: relative">
            <div class="leftpanel">
                <div class="leftmenu">
                    @include('menu::menu')
                </div>
            </div>
            <div class="rightpanel {{ $section }}">
                <div class="primaryContent">
                    @include('global::sections.appUrlWarning')
                    @isset($action, $module)
                        @include("$module::$action")
                    @else
                        @yield('content')
                    @endisset
                    <div class="clearfix"></div>
                    @include('global::sections.footer')
                </div>
            </div>
        </div>
        <div class="menu-backdrop" aria-hidden="true"></div>
    </div>
    @include('global::sections.pageBottom')
    <div id="lt-page-scripts">
        @stack('scripts')
    </div>
    @include('help::helpermodal')
</body>
</html>
