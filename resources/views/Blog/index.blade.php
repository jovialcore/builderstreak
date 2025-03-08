@extends('layouts.guest')

@section('content')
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
                        <a href="{{ route('auth.continueWithGoogle') }}" class="btn btn-primary w-100">Get Started</a>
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
