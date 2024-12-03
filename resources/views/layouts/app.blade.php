<!DOCTYPE html>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    
        <title>BuilderStreak</title>


    
        <meta name="description" content="Document your building journey with Builder Streak. Track, share, and celebrate your creative progress. Whether you're coding for 100 days or building in public, leave an inspiring trail that showcases your growth." />
    
        <meta http-equiv="refresh" content="{{ config('session.lifetime') * 60 }}">
        
        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website" />
        <meta property="og:url" content="{{config('app.url')}}" />
        <meta property="og:title" content="Builder Streak | Dashboard" />
        <meta property="og:description" content="Document your building journey with Builder Streak. Track, share, and celebrate your creative progress, and leave an inspiring trail that motivates others." />
        <meta property="og:image" content="{{asset('assets/img/seoMetaa/preview-banner.png')}}" />
    
        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image" />
        <meta property="twitter:url" content="{{config('app.url')}}" />
        <meta property="twitter:title" content="BuilderStreak" />
        <meta property="twitter:description" content="Document your building journey with Builder Streak. Share and celebrate your creative progress, inspiring others with your trail." />
        <meta property="twitter:image" content="{{asset('assets/img/seoMetaa/preview-banner.png')}}" />
    
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.png" />
    
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
            rel="stylesheet" />
    
        <link rel="stylesheet" href="/../assets/vendor/fonts/boxicons.css" />
    
        <!-- Core CSS -->
        <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    
        <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}"
            class="template-customizer-theme-css" />
    
        <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    
        <!-- Vendors CSS -->
        <link rel="stylesheet" href="{{ asset(' /assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    
        <!-- Page CSS -->
        <!-- Page -->
        <link rel="stylesheet" href=" {{ asset('assets/vendor/css/pages/page-auth.css') }}" />
    
        <!-- Helpers -->
        <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
        
        @stack('custom-style')
    
        @vite('resources/js/app.js')
        {{-- <script src="assets/js/config.jsx"></script> --}}
    </head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            @auth
                @include('layouts.menu')
            @endauth

            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @auth
                    @include('layouts.navbar')
                @endauth


                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- display all content -->
                        @yield('content')
                        <!--/ display all content -->
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                  {{-- @include('layouts.footer') --}}
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    @stack('scripts')


    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>
