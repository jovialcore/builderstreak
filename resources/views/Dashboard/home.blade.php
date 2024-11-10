@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-6 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Welcome back, {{ auth()->user()->name }} 👋</h5>
                            <p class="mb-4">
                                @if (isset($details['percentageLeft']))
                                    You have completed <span
                                        class="fw-medium"><b>{{ $details['percentageLeft'] ?? 0 . '%' }}</b></span> of your
                                    active
                                    streak.
                                @else
                                    You have no active streak.
                                @endif



                            </p>

                            @if (isset($details['streakTiny']))
                                <a href="{{ route('streak.view', $details['streakTiny']->url_slug) }}"
                                    class="btn btn-sm btn-outline-primary">View Streak</a>
                            @else
                                <a href="{{ route('streak.create') }}" class="btn btn-sm btn-primary">Create a streak 💪</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-4 order-1">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="../assets/img/icons/unicons/chart-success.png" alt="chart success"
                                        class="rounded" />
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <span class="fw-medium d-block mb-1">No of remaining Streak Days </span>
                            <h3 class="card-title mb-2">{{ $details['remainingDaysLeft'] ?? 0 }}</h3>
                            <small class="text-danger fw-medium"><i class="bx bx-up-arrow-alt"></i> Out of
                                {{ $details['totalDays'] ?? 0 }} day
                                remaining</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card"
                                        class="rounded" />
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                        <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <span>Total tweets recoreded so far for this active Streak:</span>
                            <h3 class="card-title text-nowrap mb-1">{{ $details['streakTiny']->streak_tweets_count ?? 0 }}
                            </h3>
                            {{-- <small class="text-success fw-medium"><i class="bx bx-up-arrow-alt"></i> +28.42%</small> --}}
                        </div>
                    </div>
                </div>

                {{-- <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between flex-sm-row flex-column gap-3">
                                <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                                    <div class="card-title">
                                        <h5 class="text-nowrap mb-2">Top Performing Streak</h5>
                                        <span class="badge bg-label-warning rounded-pill">Jan-june</span>
                                    </div>
                                    <h6> #Social Media App </h6>
                                    <div class="mt-sm-auto">
                                        <h4 class="mb-0">82k Impressions</h4>
                                    </div>
                                </div>
                                <div id="profileReportChart"></div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>


    </div>

    <!-- Hoverable Table rows -->
    <div class="card">
        <h5 class="card-header">Top 10 Streaks !</h5>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Streak Name</th>
                        <th>Date Started</th>
                        <th>Total Impressions </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                @if (isset($details['topStreaks']))
                    <tbody class="table-border-bottom-0">

                        @foreach ($details['topStreaks'] as $topStreak)
                            <tr>
                                <td>
                                    <i class="bx bxl-angular bx-sm text-danger me-3"></i>
                                    <span class="fw-medium">{{ $topStreak->name }}</span>
                                </td>
                                <td> -- </td>
                                <td>

                                    ---
                                    {{-- <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
                                    <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                        class="avatar avatar-xs pull-up" title="Lilian Fuller">
                                        <img src="../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle" />
                                    </li>
                                    <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                        class="avatar avatar-xs pull-up" title="Sophia Wilkerson">
                                        <img src="../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle" />
                                    </li>
                                    <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                        class="avatar avatar-xs pull-up" title="Christina Parker">
                                        <img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle" />
                                    </li>
                                </ul> --}}
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="bx bx-trash me-1"></i>
                                                Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
            </table>
            @endif
        </div>
    </div>
    <!--/ Hoverable Table rows -->
@endsection
