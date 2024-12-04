<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuilderStreak - Track and Celebrate Your Building Journey</title>
    <meta name="description"
        content="BuilderStreak helps you document your building journey, track progress, share milestones, and celebrate creative growth. Whether you're coding, designing, or building in public, showcase your story with inspiring transparency." />

    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.png" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="BuilderStreak - Track and Celebrate Your Building Journey">
    <meta property="og:description"
        content="BuilderStreak helps you document your building journey, track progress, share milestones, and celebrate creative growth. Whether you're coding, designing, or building in public, showcase your story with inspiring transparency.">
    <meta property="og:url" content="{{ config('app.url') }}">
    <meta property="og:image"
        content="https://res.cloudinary.com/chidiebere/image/upload/v1733148184/Screenshot_from_2024-12-02_15-02-14.png">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="BuilderStreak - Track and Celebrate Your Building Journey">
    <meta name="twitter:description"
        content="BuilderStreak helps you document your building journey, track progress, share milestones, and celebrate creative growth. Whether you're coding, designing, or building in public, showcase your story with inspiring transparency.">
    <meta name="twitter:image"
        content="https://res.cloudinary.com/chidiebere/image/upload/v1733148184/Screenshot_from_2024-12-02_15-02-14.png">

    <!-- LinkedIn / WhatsApp -->
    <meta property="og:image:alt"
        content="A creative and inspiring image symbolizing progress and milestones in the BuilderStreak journey.">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ config('app.url') }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4a5568;
            --secondary-color: #718096;
            --accent-color: #6366f1;
            --bg-faded: #f8fafc;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--primary-color);
            background-color: #ffffff;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .hero-section {

            position: relative;
            padding: 120px 0;
            overflow: hidden;
        }


        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* background-image: url("path/to/your/background-icons.svg"); */
            background: beige;
            background-repeat: no-repeat;
            background-size: auto 100%;
            background-position: left center;
            z-index: -1;
        }

        @media (max-width: 767px) {
            .hero-section {
                padding: 80px 0;
                position: relative;
                padding: 120px 0px 85px 0px;
                overflow: hidden;




            }



        }

        @media(max-width:426px) {
            .lead {
                text-align: center;


            }

        }

        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .pricing-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .pricing-card:hover {
            transform: translateY(-5px);
        }

        .pricing-card.featured {
            border: 2px solid var(--accent-color);
        }

        .btn-primary {
            background-color: var(--accent-color);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
        }

        .footer {
            background: beige;
            padding: 60px 0;

        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" style="background: #f7f7f7">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">BuilderStreak</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="https://builderstreak.kit.com/2541d6017f">Join Waitlist </a </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" style="">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4  display-sm-7 fw-bold mb-4 text-dark text-center text-sm-start">Document Your
                        Building Journey</h1>
                    <p class="lead mb-4 text-dark text-center text-md-start">Automatically Track, share, and celebrate
                        your creative
                        progress. Whether you're
                        coding for
                        100 days or building in public, leave a trail that inspires.</p>
                    <div class="d-flex gap-3 ">
                        <a href="https://builderstreak.kit.com/2541d6017f"
                            class="btn btn-primary mx-auto mx-md-0 ms-md-start"> Join Waitlist.
                            ✋</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-flex">
                    <img src="{{ asset('images/Landing/pop.png') }}" alt="Builder Journey Dashboard"
                        class="img-fluid rounded-4 ">
                </div>

            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5" style="background: #f7f7f7">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-4 display-sm-2">Everything You Need to Build in Public</h2>
                <p class="text-muted">Track your progress, engage with your audience, and grow your presence</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <h3 class="h5 mb-3">Document Your Journey</h3>
                        <p class="text-muted">Create beautiful documentation of you share publicly (#buildInPublic,
                            #100DaysOfCode, etc) that's easy to share and
                            reference later.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <h3 class="h5 mb-3">AI-Powered Insights</h3>
                        <p class="text-muted">Get intelligent feedback on your ideas and validate your approach with our
                            AI assistant.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <h3 class="h5 mb-3">Track Your Progress</h3>
                        <p class="text-muted">Visualize your journey, reflect on your achievements, and share your
                            growth with others.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-5 " style="">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Simple, Transparent Pricing</h2>
                <p class="text-muted">Choose the plan that fits your building journey</p>
            </div>
            <div class="row g-4 justify-content-center ">
                <div class="col-md-4 ">
                    <div class="pricing-card p-4  bg-light">
                        <h3 class="fw-bold">Starter</h3>
                        <div class="h2 mb-3">Free</div>
                        <ul class="list-unstyled">
                            <li class="mb-2">✓ Journey tracking</li>
                            <li class="mb-2">✓ Public timeline</li>
                            <li class="mb-2">✓ X( formerly twitter ) integration</li>
                            <li class="mb-2">✓ Reach a potential audience</li>
                            <li class="mb-2">✓ Sharable Profle handles</li>

                        </ul>
                        <a href="https://builderstreak.kit.com/2541d6017f" class="btn btn-primary w-100">Join Waitlist </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pricing-card featured p-4 bg-light">
                        <h3 class="fw-bold">Pro</h3>
                        <div class="h2 mb-3">$9/mo</div>
                        <ul class="list-unstyled">
                            <li class="mb-2">✓ Everything in Starter</li>
                            <li class="mb-2">✓ AI-powered feedback</li>
                            <li class="mb-2">✓ Analytics dashboard</li>
                            <li class="mb-2">✓ Custom hashtag tracking</li>
                            <li class="mb-2">✓ and more</li>
                        </ul>
                        <button href="#signup" class="btn btn-outline-primary w-100" disabled>Coming soon...</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h5 class="fw-bold">BuilderStreak</h5>
                    <p class="text-muted">Document, track, and share your building journey with the world.</p>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="fw-bold">Product</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-muted text-decoration-none">Features</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Pricing</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="fw-bold">Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://x.com/jovial_core/status/1835700098786881912" class="text-muted text-decoration-none">About</a></li>
                        <li><a href="#" class="text-muted text-decoration-none">Blog</a></li>
                        <li><a href="https://x.com/jovial_core" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                {{-- <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold">Stay Updated</h5>
                    <p class="text-muted">Get the latest updates about BuilderStreak</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-primary">Subscribe</button>
                    </div>
                </div> --}}
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <p class="text-muted">&copy; 2024 BuilderStreak. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-muted text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
