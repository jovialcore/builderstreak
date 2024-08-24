@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col">

            <div class="card mb-4 most-engaged-tweet">
                <div class="card-header d-flex align-items-center">
                    <i class="bx bx-trending-up me-2"></i>
                    <h5 class="card-title mb-0">Your Most Engaged Tweet</h5>

                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-3" style="border: 3px solid green">
                            "date range here "
                        </div>
                        <div class="col-9 " style="border: 3px solid red">
                            "list all tweets here "
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <br />
        <br />

        <div class="card mb-4">
            <h5 class="card-header"> Most Engaged ------
            </h5>
            <div class="card-body">
                <div class="row gy-3">
                    <div class="col-xl-3 col-4">
                        <h6 class="text-light">Days</h6>

                        <h3 class="card-title text-nowrap mb-1">--- </h3>

                    </div>
                    <div class="col-xl-3 col-4">
                        <h6 class="text-light">Tweets </h6>

                        <h3 class="card-title text-nowrap mb-1"> --- </h3>

                    </div>
                    <div class="col-xl-3 col-4">
                        <h6 class="text-light">Retweets </h6>

                        <h3 class="card-title text-nowrap mb-1"> -----------</h3>

                    </div>
                    <div class="col-xl-3 col-4">
                        <h6 class="text-light">Comments</h6>

                        <h3 class="card-title text-nowrap mb-1"> ----------------- </h3>

                    </div>

                    <div class="col-xl-3 col-4">
                        <h6 class="text-light"> Quotes </h6>

                        <h3 class="card-title text-nowrap mb-1"> ---------------- </h3>
                    </div>

                    <div class="col-xl-3 col-4">
                        <h6 class="text-light">Impressions </h6>

                        <h3 class="card-title text-nowrap mb-1"> --------------------- </h3>
                    </div>


                </div>
            </div>
        </div>


        Graphics design --something you can share on your socials

    </div>
@endsection
