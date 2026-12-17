<!DOCTYPE html>
<html dir="{{ __('language.direction') }}" lang="{{ __('language.code') }}">

<head>
    <!DOCTYPE html>
    <html dir="{{ __('language.direction') }}" lang="{{ __('language.code') }}">

    <head>
        @include('global::sections.header')
        @stack('styles')
    </head>

<body class="loginpage" style="height:100%;" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>
    <div class="header hidden-gt-sm tw-p-[10px]" style="background:var(--header-gradient)">
        <a href="{!! BASE_URL !!}" target="_blank">
            <img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" class="tw-h-full" style="width:240px; max-width:100%; height:auto; object-fit:contain;" alt="সময় Project Management" />
        </a>
    </div>
    <div class="row" style="height:100%; width:99%;">
        <div class="col-md-4 hidden-phone regLeft">
            <div class="logo">
                <a href="{!! BASE_URL !!}" target="_blank"><img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" style="width:240px; max-width:100%; height:auto;" alt="সময় Project Management" /></a>
            </div>
            <div class="welcomeContent">
                <h1 class="mainWelcome">{{ __('headlines.oops_something_off') }}</h1>
            </div>
        </div>
        <div class="col-md-8 col-sm-12 regRight">
            <div class="regpanel">
                <div class="regpanelinner">
                    @isset($action, $module)
                    @include("$module::$action")
                    @else
                    @yield('content')
                    @endisset
                </div>
            </div>
        </div>
    </div>
    @include('global::sections.pageBottom')
    @stack('scripts')
</body>

</html>

@include('global::sections.header')
@stack('styles')
</head>

<body class="loginpage" style="height:100%;" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>
    <!DOCTYPE html>
    <html dir="{{ __('language.direction') }}" lang="{{ __('language.code') }}">

    <head>
        @include('global::sections.header')
        @stack('styles')
    </head>

    <body class="loginpage" style="height:100%;" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>
        <div class="header hidden-gt-sm tw-p-[10px]" style="background:var(--header-gradient)">
            <a href="{!! BASE_URL !!}" target="_blank">
                <!DOCTYPE html>
                <html dir="{{ __('language.direction') }}" lang="{{ __('language.code') }}">

                <head>
                    @include('global::sections.header')
                    @stack('styles')
                </head>

                <body class="loginpage" style="height:100%;" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>
                    <div class="header hidden-gt-sm tw-p-[10px]" style="background:var(--header-gradient)">
                        <a href="{!! BASE_URL !!}" target="_blank">
                            <img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" class="tw-h-full" style="width:240px; max-width:100%; height:auto; object-fit:contain;" alt="সময় Project Management" />
                        </a>
                    </div>
                    <div class="row" style="height:100%; width:99%;">
                        <div class="col-md-4 hidden-phone regLeft">
                            <div class="logo">
                                <a href="{!! BASE_URL !!}" target="_blank"><img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" style="width:240px; max-width:100%; height:auto;" alt="সময় Project Management" /></a>
                            </div>
                            <div class="welcomeContent">
                                <h1 class="mainWelcome">{{ __('headlines.oops_something_off') }}</h1>
                            </div>
                        </div>
                        <div class="col-md-8 col-sm-12 regRight">
                            <div class="regpanel">
                                <div class="regpanelinner">
                                    @isset($action, $module)
                                    @include("$module::$action")
                                    @else
                                    @yield('content')
                                    @endisset
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('global::sections.pageBottom')
                    @stack('scripts')
                </body>

                </html>

            </a>
        </div>
        <div class="row" style="height:100%; width:99%;">
            <div class="col-md-4 hidden-phone regLeft">
                <div class="logo">
                    <a href="{!! BASE_URL !!}" target="_blank"><img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" style="width:240px; max-width:100%; height:auto;" alt="সময় Project Management" /></a>
                </div>
                <div class="welcomeContent">
                    <h1 class="mainWelcome">{{ __('headlines.oops_something_off') }}</h1>
                </div>
            </div>
            <div class="col-md-8 col-sm-12 regRight">
                <div class="regpanel">
                    <div class="regpanelinner">
                        @isset($action, $module)
                        @include("$module::$action")
                        @else
                        @yield('content')
                        @endisset
                    </div>
                </div>
            </div>
        </div>
        @include('global::sections.pageBottom')
        @stack('scripts')
    </body>

    </html>
    <div class="row" style="height:100%; width:99%;">
        <div class="col-md-4 hidden-phone regLeft">
            <div class="logo">
                <a href="{!! BASE_URL !!}" target="_blank"><img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" style="width:240px; max-width:100%; height:auto;" alt="সময় Project Management" /></a>
            </div>
            <div class="welcomeContent">
                <h1 class="mainWelcome">{{ __('headlines.oops_something_off') }}</h1>
            </div>
        </div>
        <div class="col-md-8 col-sm-12 regRight">
            <div class="regpanel">
                <div class="regpanelinner">
                    @isset($action, $module)
                    @include("$module::$action")
                    @else
                    @yield('content')
                    @endisset
                </div>
            </div>
        </div>
    </div>
    @include('global::sections.pageBottom')
    @stack('scripts')
</body>

</html>