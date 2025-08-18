@extends('layouts.guest')
@section('content')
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
                        @if (auth()->check())
                            <a href="{{ route('dashboard') }}"
                                class="btn btn-primary mx-auto mx-md-0 ms-md-start">
                               Dashboard
                            </a>
                        @else
                            <a href="{{ route('auth.continueWithGoogle') }}"
                                class="btn btn-primary mx-auto mx-md-0 ms-md-start">
                                Get started
                                ✍️</a>
                        @endif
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
                        <a href="{{ route('auth.continueWithGoogle') }}" class="btn btn-primary w-100">Get Started </a>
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
@endsection
