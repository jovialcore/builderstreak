@extends('single-page-layout.app')

@section('content')
    <style>
        .error-container {
            min-height: 100vh;
            padding: 0rem;
        }

        .error-image {
            max-width: 100%;
            height: auto;
        }

        @media (min-width: 768px) {

            .error-container {
                min-height: 100vh;
                padding: 2rem;
            }

            .error-image {
                max-width: 500px;
            }
        }
    </style>

    <div class="container-fluid error-container d-flex align-items-center justify-content-center">
        <div class="text-center">
            <h1 class="display-1 fw-bold text-tertiary mb-4">Private Streak</h1>
            <div class="card ">
                <div class="card-body p-3 p-md-5">
                    <h2 class="card-title mb-4">⚠️ Access Restricted</h2>
                    <p class="card-text mb-4">This streak has been made private by the owner.</p>
                    <img src="{{ asset('assets/img/illustrations/page-misc-error-light.png') }}"
                        alt="Private Page Illustration" class="img-fluid mb-4 error-image">
                    <div class="mt-4">
                        <a href="{{ url('/') }}" class="btn btn-secondary mb-2 mb-md-0 me-md-2">Back to Home</a>
                        <a href="https://builderstreak.com" class="btn btn-outline-secondary">Start Your Own Streak</a>
                    </div>
                    <p class="mt-4 text-muted">New to Builder Streak? <a href="https://builderstreak.com/register">Sign
                            up</a> and start creating your own streaks today!</p>
                </div>
            </div>
        </div>
    </div>
@endsection
