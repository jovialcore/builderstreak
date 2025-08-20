@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card ">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-0">
                    <h4 class="mb-0">Connect Your GitHub Project : Track commits and tell a story.</h4>
                </div>
                <div class="card-body">
                    @if(session('github_connected'))
                        <div class="alert alert-success">
                            GitHub account connected successfully!
                        </div>
                    @endif

                    @if(empty($repositories))
                        <div class="text-center py-4">
                            <a href="{{ route('github.authorize') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-github me-2"></i>Connect GitHub Account
                            </a>
                            <p class="text-muted mt-3">Connect your GitHub account to start tracking your projects</p>
                        </div>
                    @else
                        <form action="{{ route('github.select-project') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="repository" class="form-label">Select a Project</label>
                                <select class="form-select" id="repository" name="repository" required>
                                    <option value="" selected disabled>Choose a project...</option>
                                    @foreach($repositories as $repo)
                                        <option value="{{ $repo['full_name'] }}">{{ $repo['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Continue</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
