<!DOCTYPE html>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>BuilderStreak</title>

    <meta name="description"
        content="Document your building journey with Builder Streak. Track, share, and celebrate your creative progress. Whether you're coding for 100 days or building in public, leave an inspiring trail that showcases your growth." />

    <!--- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.png" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ config('app.url') }}" />
    <meta property="og:title" content="Builder Streak | Dashboard" />
    <meta property="og:description"
        content="Document your building journey with Builder Streak. Track, share, and celebrate your creative progress, and leave an inspiring trail that motivates others." />
    <meta property="og:image"
        content="https://res.cloudinary.com/chidiebere/image/upload/v1733148184/Screenshot_from_2024-12-02_15-02-14.png" />

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:url" content="{{ config('app.url') }}" />
    <meta property="twitter:title" content="BuilderStreak" />
    <meta property="twitter:description"
        content="Document your building journey with Builder Streak. Share and celebrate your creative progress, inspiring others with your trail." />
    <meta property="twitter:image"
        content="https://res.cloudinary.com/chidiebere/image/upload/v1733148184/Screenshot_from_2024-12-02_15-02-14.png" />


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


    <style>
        :root {
            --primary-color: #4a5568;
            --secondary-color: #718096;
            --accent-color: #6366f1;
            --bg-faded: #f8fafc;
            --text-muted: #64748b;
        }

        body {
            background: #f5f5f9;



        }



        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }


        .footer {
            background: beige;
            padding: 60px 0;
            color: red;
        }

        .nav-link {
            color: #4a5568;
        }

        .guest-text-color-footer {

            color: #4a5568;

        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top py-3" style="background: #ffffff">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">BuilderStreak</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ config('app.url') }}#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ config('app.url') }}#pricing">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="{{ route('auth.continueWithGoogle') }}">Start a free
                            trial</a </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar ">
        <div class="layout-container">


            <!-- Layout container -->
            <div class="layout-page">

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- display all content -->
                        @yield('content')
                        <!--/ display all content -->
                    </div>

                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

    </div>
    <!-- / Layout wrapper -->


    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold">BuilderStreak</h5>
                    <p class="guest-text-color-footer">Document, track, and share your building journey with the world.
                    </p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5 class="fw-bold">Product</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="guest-text-color-footer text-decoration-none">Features</a></li>
                        <li><a href="#" class="guest-text-color-footer text-decoration-none">Pricing</a></li>
                        <li><a href="#" class="guest-text-color-footer text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5 class="fw-bold">Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="guest-text-color-footer text-decoration-none">About</a></li>
                        <li><a href="#" class="guest-text-color-footer text-decoration-none">Blog</a></li>
                        <li><a href="#" class="guest-text-color-footer text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold">Stay Updated</h5>
                    <p class="guest-text-color-footer">Get the latest updates about BuilderStreak</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-primary">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <p class="guest-text-color-footer">&copy; 2024 BuilderStreak. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="guest-text-color-footer text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="guest-text-color-footer text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')


    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>
