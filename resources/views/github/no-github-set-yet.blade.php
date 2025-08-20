@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-0">
                    <h4 class="mb-0">Connect Your GitHub Account</h4>
                </div>
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-github fs-1 text-dark"></i>
                    </div>
                    <h3 class="mb-3">GitHub Integration Required</h3>
                    <p class="text-muted mb-4">To track your repositories and commits, please connect your GitHub account first.</p>
                    <a href="{{ route('github.authorize') }}" class="btn btn-dark">
                        <i class="bi bi-github me-2"></i> Connect with GitHub
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
