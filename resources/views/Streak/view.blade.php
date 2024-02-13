@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header">All time recorded stats for engagments for this Streak </h5>
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Days</h6>

                            <h3 class="card-title text-nowrap mb-1">20</h3>

                        </div>
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Tweets </h6>

                            <h3 class="card-title text-nowrap mb-1">13</h3>

                        </div>
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Retweets </h6>

                            <h3 class="card-title text-nowrap mb-1">7</h3>

                        </div>
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Comments</h6>

                            <h3 class="card-title text-nowrap mb-1">4</h3>

                        </div>

                        <div class="col-xl-3 col-4">
                            <h6 class="text-light"> Quotes </h6>

                            <h3 class="card-title text-nowrap mb-1">17</h3>
                        </div>

                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Impressions </h6>

                            <h3 class="card-title text-nowrap mb-1">2.0k</h3>
                        </div>

                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Follower counts</h6>

                            <h3 class="card-title text-nowrap mb-1">19</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Top Tweets -->
    <div class="card">
        <h5 class="card-header">Top Tweets for  "launch a new app"</h5>
        <div class="table-responsive text-nowrap">
            <table class="table table-borderless">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Comments</th>
                        <th>Retweets</th>
                        <th>The tweet </th>      
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <i class="bx bxl-twitter bx-sm text-dark me-3"></i>
                            <span class="fw-medium"> I started programming ...</span>
                        </td>
                        <td>5</td>
                        <td>
                            12
                        </td>
                        <td><span class="badge bg-label-primary me-1">View</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <!--/ Borderless Table -->
@endsection
