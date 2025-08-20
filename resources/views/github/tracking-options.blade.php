@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card ">
                    <div class="card-header shadow-none bg-white d-flex justify-content-between align-items-center border-0">
                        <h4 class="mb-0">Track Repository: {{ $repositoryName }}</h4>
                        <a href="{{ route('github.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="text-center p-4 h-100 d-flex flex-column border rounded">
                                    <div class="mb-3">
                                        <i class="bi bi-arrow-repeat fs-1 text-primary"></i>
                                    </div>
                                    <h5>Start Fresh</h5>
                                    <p class="text-muted mb-2">Generate a story from your core github activity from today!</p>
                                    <form action="{{ route('github.start-tracking') }}" method="POST" class="mt-auto">
                                        @csrf
                                        <input type="hidden" name="repository" value="{{ $repositoryName }}">
                                        <input type="hidden" name="tracking_type" value="fresh">


                                        <input type="checkbox" name="tracking_type" value="commits" checked>
                                        <label for="commits">Commits</label>

                                        <input type="checkbox" name="tracking_type" value="pull_requests" checked>
                                        <label for="pull_requests">Pull Requests</label>

                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary ">
                                                Start Fresh Tracking
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-center p-4 h-100 d-flex flex-column border rounded">
                                    <div class="mb-3">
                                        <i class="bi bi-calendar3 fs-1 text-secondary"></i>
                                    </div>
                                    <h5>Custom Start Date</h5>
                                    <p class="text-muted mb-3">Track commits starting from a specific date</p>
                                    <form action="{{ route('github.start-tracking') }}" method="POST"
                                        class="needs-validation mt-auto" novalidate>
                                        @csrf
                                        <input type="hidden" name="repository" value="{{ $repositoryName }}">
                                        <input type="hidden" name="tracking_type" value="custom">
                                        <div class="mb-3">
                                            <input type="date" class="form-control" name="start_date"
                                                max="{{ date('Y-m-d') }}" required>
                                            <div class="invalid-feedback">
                                                Please select a valid date
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary ">
                                            Start with Date
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Enable form validation
            (function() {
                'use strict'
                var forms = document.querySelectorAll('.needs-validation')
                Array.prototype.slice.call(forms).forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
            })()
        </script>
    @endpush
@endsection
