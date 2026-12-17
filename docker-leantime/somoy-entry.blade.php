<!DOCTYPE html>
<html dir="{{ __('language.direction') }}" lang="{{ __('language.code') }}">

<head>
    @include('global::sections.header')
    <style>
        /* Left panel logo (desktop) */
        .regLeft .logo .somoyLogo {
            width: 200px;
            height: auto;
            max-width: 100%;
            object-fit: contain;
        }

        /* Logo above the login form (center/right panel) */
        .regpanelinner>a.formLogo {
            display: block;
            margin-bottom: 20px;
        }

        .regpanelinner>a.formLogo .somoyLogo {
            width: 130px;
            height: auto;
            max-width: 60%;
            object-fit: contain;
        }

        /* Mobile header logo */
        .header .somoyLogo {
            width: 150px;
            height: auto;
            max-width: 100%;
            object-fit: contain;
        }

        /* Small corner brand mark */
        .somoyBrandMark {
            position: fixed;
            bottom: 10px;
            right: 10px;
        }

        .somoyBrandMark .somoyLogo {
            width: 100px;
            height: auto;
            opacity: .8;
        }

        body.loginpage {
            overflow-x: hidden;
        }

        @media (max-width: 600px) {
            .regpanelinner>a.formLogo .somoyLogo {
                width: 110px;
            }

            .header .somoyLogo {
                width: 130px;
            }

            .somoyBrandMark .somoyLogo {
                width: 80px;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="loginpage" style="height:100%;" hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'>

    <div class="header hidden-gt-sm tw-p-[10px]" style="background:var(--header-gradient)">
        <a href="{!! BASE_URL !!}" target="_blank">
            <img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" class="somoyLogo" alt="সময় Project Management" />
        </a>
    </div>

    <div class="row" style="min-height:100vh; width:100%; margin:0;">
        <div class="col-md-4 hidden-phone regLeft">
            <div class="logo">
                <a href="{!! BASE_URL !!}" target="_blank">
                    <img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" class="somoyLogo" alt="সময় Project Management" />
                </a>
            </div>

            <div class="welcomeContent">
                @dispatchFilter('welcomeText', '<h1 class="mainWelcome">'.$language->__("headlines.welcome_back").'</h1>')
            </div>

            @dispatchFilter('belowWelcomeText', '')
        </div>
        <div class="col-md-8 col-sm-12 regRight">
            <div class="regpanel">
                <div class="regpanelinner">
                    <a class="formLogo" href="{!! BASE_URL !!}" target="_blank">
                        <img src="{{ BASE_URL }}/dist/images/somoy_logo_dark_theme.png" class="somoyLogo" alt="সময় Project Management" />
                    </a>

                    @isset($action, $module)
                    @include("$module::$action")
                    @else
                    @yield('content')
                    @endisset
                </div>
            </div>
        </div>
        <div class="somoyBrandMark">
            <img class="somoyLogo" src="{!! BASE_URL !!}/dist/images/somoy_project_management_logo.png" alt="সময় Project Management">
        </div>
    </div>

    @include('global::sections.pageBottom')
    @stack('scripts')
</body>

</html>