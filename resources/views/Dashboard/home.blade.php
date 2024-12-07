@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-dismissible fade show" role="alert">
                Just another day!
                <br />
                <span class="card-title text-primary">Welcome back, {{ auth()->user()->name }} 👋</span>

                @if (isset($details['percentageLeft']))
                    <span class="fw-medium">
                        You have completed
                        <b>{{ $details['percentageLeft'] . '%' ?? 0 . '%' }}</b>of
                        your
                        active
                        streak.
                    </span>
                @else
                    You have no active streak. Create one.

                    <div class="mt-2">

                        <a href="{{ route('streak.create') }}" class="btn btn-sm btn-primary">Create a streak 💪</a>
                    </div>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>

        {{-- 
        <div class="col-lg-4 mb-4 order-0 col-4">

            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-12">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Welcome back, {{ auth()->user()->name }} 👋</h5>
                            <p class="mb-4">
                                @if (isset($details['percentageLeft']))
                                    You have completed <span
                                        class="fw-medium"><b>{{ $details['percentageLeft'] . '%' ?? 0 . '%' }}</b></span> of
                                    your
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
                </div>
            </div>
        </div> --}}



        <div class="col-sm-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class=" mb-2 flex-grow-1 d-flex align-items-center">
                        <div class="avatar">
                            <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded me-2" />

                        </div>
                        <div class="flex-grow-1 text-end">
                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-bulb bx-xs'></i> <span>Progress starting from the day you choose to start your streak before the last day. Turns 100% on the day streak ends.</span>">
                            </i>
                        </div>
                    </div>

                    <div class="card-title mb-0 d-flex align-items-center justify-content-between"
                        style="border: 3px solid gren">

                        <div class="d-flex align-items-center flex-grow-1 justify-content-center"
                            style="border: 4px solid ed">
                            <span> Progress:</span>
                            <h3 class="card-title text-nowrap mb-0 ms-1">

                                @if (isset($details['percentageLeft']))
                                    <span class="{{ $details['percentageLeft'] == 100 ? 'text-success' : '' }}">
                                        {{ $details['percentageLeft'] ?? 0 }}<span style="font-size: 16px">%</span></span>
                                @else
                                    0%
                                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="col-sm-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class=" mb-2 flex-grow-1 d-flex align-items-center">
                        <div class="avatar">
                            <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded me-2" />

                        </div>
                        <div class="flex-grow-1 text-end">
                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-bulb  bx-xs'></i> <span>Total days from start date to end date.</span>">
                            </i>
                        </div>
                    </div>


                    <div class="card-title mb-0 d-flex align-items-center justify-content-between"
                        style="border: 3px solid gren">

                        <div class="d-flex align-items-center flex-grow-1 justify-content-center"
                            style="border: 4px solid ed">
                            <span>Total Days:</span>
                            <h3 class="card-title text-nowrap mb-0 ms-2">
                                {{ $details['totalDays'] ?? 0 }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="col-sm-3 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class=" mb-2 flex-grow-1 d-flex align-items-center">
                        <div class="avatar">
                            <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded me-2" />

                        </div>
                        <div class="flex-grow-1 text-end">
                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-bulb bx-xs'></i> <span>Days remaining before your streak is complete. </span>">
                            </i>
                        </div>
                    </div>


                    <div class="card-title mb-0 d-flex align-items-center justify-content-between"
                        style="border: 3px solid gren">

                        <div class="d-flex align-items-center flex-grow-1 justify-content-center"
                            style="border: 4px solid ed">
                            <span>Total Days left:</span>
                            <h3 class="card-title text-nowrap mb-0 ms-2 text-danger">
                                {{ $details['remainingDaysLeft'] ?? 0 }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="col-sm-3 col-6 mb-4 ">
            <div class="card">
                <div class="card-body">
                    <div class=" mb-2 flex-grow-1 d-flex align-items-center">
                        <div class="avatar">
                            <img src="../assets/img/icons/unicons/wallet-info.png" alt="Credit Card" class="rounded me-2" />

                        </div>
                        <div class="flex-grow-1 text-end">
                            <i class="bx bx-info-circle text-secondary" data-bs-toggle="tooltip" data-bs-offset="0,4"
                                data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-bulb bx-xs'></i> <span>Trails is our word for things like tweets or posts from X, linkedin, facebook, etc</span>">
                            </i>
                        </div>
                    </div>


                    <div class="card-title mb-0 d-flex align-items-center justify-content-between"
                        style="border: 3px solid gren">
                        <div class="d-flex align-items-center flex-grow-1 justify-content-center"
                            style="border: 4px solid ed">
                            <span>Total trails:</span>
                            <h3 class="card-title text-nowrap mb-0 ms-2">
                                {{ $details['streakTiny']->streak_tweets_count ?? 0 }}
                            </h3>
                        </div>
                    </div>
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
                                    <i class="bx bx-trophy bx-sm text-danger me-3"></i>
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
                                            <a class="dropdown-item"
                                                href="{{ route('streak.view', $topStreak->url_slug) }}"><i <i
                                                    class="bx bx-show me-1"></i> View </a>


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
