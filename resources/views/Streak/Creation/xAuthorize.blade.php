@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-center align-items-center h-100">
    <div class="authentication-inner w-md-75">
        <!-- Register -->
        <div class="card">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <a href="index.html" class="app-brand-link gap-2">
                        <span class="app-brand-logo demo">
                            👨‍🍳
                        </span>
                    </a>
                </div>
                <!-- /Logo -->
                <h4 class="mb-2 text-center">Connect Your X Account</h4>
                <p class="mb-4 text-center">
                    Use your X account to get started with Builder Streak and begin tracking your journey.
                </p>
                <div class="mb-3">
                    <a href="{{ route('streak.x-authorize.redirect') }}" class="btn btn-dark d-grid w-100 text-white">Connect</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
