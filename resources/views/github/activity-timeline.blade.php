@extends('layouts.app')

@section('content')
@push('scripts')
    <script src="{{ asset('js/github-activity.js') }}"></script>
@endpush

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-none">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-0">
                    <h4 class="mb-0">Activity Timeline: {{ $repositoryName }}</h4>
                    <a href="{{ route('github.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Repositories
                    </a>
                </div>
                <div class="card-body">
                    @foreach($activities as $date => $dayActivities)
                        <div class="timeline-day mb-5 border rounded-3 p-3">
                            <div class="timeline-date">
                                {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
                            </div>

                            @foreach($dayActivities as $activity)
                                <div class="timeline-item mb-4">
                                    <div class="timeline-badge">
                                        <i class="bi bi-{{ $activity['type'] === 'commit' ? 'git' : 'git-pull-request' }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                @if($activity['type'] === 'commit')
                                                    <a href="#" class="text-decoration-none text-dark commit-link" 
                                                       data-commit="{{ htmlspecialchars(json_encode($activity), ENT_QUOTES, 'UTF-8') }}">
                                                        <h6 class="mb-1">{{ $activity['message'] }}</h6>
                                                    </a>
                                                @else
                                                    <a href="#" class="text-decoration-none text-dark pr-link" 
                                                       data-pr="{{ htmlspecialchars(json_encode($activity), ENT_QUOTES, 'UTF-8') }}">
                                                        <h6 class="mb-1">#{{ $activity['number'] }} {{ $activity['title'] }}</h6>
                                                    </a>
                                                @endif
                                                <p class="text-muted small mb-0">
                                                    {{ $activity['time'] }} • {{ $activity['author'] }}
                                                    @if($activity['type'] === 'commit')
                                                        <span class="ms-2">
                                                            <i class="bi bi-plus-circle text-success"></i> {{ $activity['additions'] }}
                                                            <i class="bi bi-dash-circle text-danger ms-1"></i> {{ $activity['deletions'] }}
                                                        </span>
                                                    @endif
                                                </p>
                                            </div>
                                            
                                            @if(isset($activity['reactions']) && count($activity['reactions']) > 0)
                                            <div class="reactions">
                                                @foreach($activity['reactions'] as $reaction => $count)
                                                    <button class="btn btn-sm btn-outline-secondary reaction-btn" 
                                                            data-activity-id="{{ $activity['id'] }}" 
                                                            data-reaction="{{ $reaction }}">
                                                        <i class="bi bi-{{ $reaction === '+1' ? 'hand-thumbs-up' : ($reaction === 'smile' ? 'emoji-smile' : 'heart') }}"></i>
                                                        <span class="reaction-count">{{ $count > 0 ? $count : '' }}</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                            @endif
                                        </div>

                                        @if($activity['type'] === 'commit')
                                            <div class="commit-hash mt-2">
                                                <code class="text-muted">{{ substr($activity['hash'], 0, 7) }}</code>
                                                @if($activity['files_changed'] > 0)
                                                    <span class="badge bg-light text-dark ms-2">
                                                        {{ $activity['files_changed'] }} {{ Str::plural('file', $activity['files_changed']) }}
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="mt-2">
                                                <span class="badge bg-light text-dark me-2">
                                                    <i class="bi bi-git-pull-request"></i> {{ $activity['commits'] }} {{ Str::plural('commit', $activity['commits']) }}
                                                </span>
                                                <span class="badge bg-light text-dark">
                                                    <i class="bi bi-chat-left-text"></i> {{ $activity['comments'] }} {{ Str::plural('comment', $activity['comments']) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Commit Details Modal -->
<div class="modal fade" id="commitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commitModalTitle">Commit Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="commitModalBody">
                <!-- Dynamic content will be inserted here -->
            </div>
            <div class="modal-footer">
                <a href="#" id="commitLink" class="btn btn-sm btn-outline-primary" target="_blank">
                    <i class="bi bi-github me-1"></i> View on GitHub
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Pull Request Details Modal -->
<div class="modal fade" id="prModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="prModalTitle">Pull Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="prModalBody">
                <!-- Dynamic content will be inserted here -->
            </div>
            <div class="modal-footer">
                <a href="#" id="prLink" class="btn btn-sm btn-outline-primary" target="_blank">
                    <i class="bi bi-github me-1"></i> View on GitHub
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Timeline base */
    .timeline-day {
        position: relative;
        padding-left: 2.5rem;
        border-left: 2px solid #e9ecef;
    }

    .timeline-date {
        font-weight: 600;
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 1rem;
        position: relative;
    }
    .timeline-date::after {
        content: '';
        display: block;
        height: 1px;
        background: #dee2e6;
        margin-top: 0.5rem;
    }

    /* Items */
    .timeline-item {
        position: relative;
    }

    .timeline-badge {
        position: absolute;
        left: -22px;
        top: 5px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 1.2rem;
    }

    .timeline-content {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .timeline-content:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .commit-hash code {
        font-size: 0.8rem;
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 6px;
    }

    /* Reactions */
    .reaction-btn {
        border-radius: 999px;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        padding: 0.15rem 0.6rem;
    }
    .reaction-btn:hover {
        background-color: #f1f3f5;
    }
    .reaction-btn.active {
        background-color: #e7f5ff;
        border-color: #339af0;
        color: #339af0;
    }
    .reaction-count {
        margin-left: 0.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
    document.querySelectorAll('.reaction-btn').forEach(button => {
        button.addEventListener('click', function() {
            const countElement = this.querySelector('.reaction-count');
            const currentCount = parseInt(countElement.textContent) || 0;
            countElement.textContent = currentCount + 1;
            
            const activityId = this.dataset.activityId;
            const reaction = this.dataset.reaction;
            fetch(`/api/activity/${activityId}/react`, { 
                method: 'POST', 
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reaction }) 
            });
            
            this.classList.add('active');
            setTimeout(() => this.classList.remove('active'), 200);
        });
    });
</script>
@endpush
@endsection
