@extends('layouts.app')
@section('content')
    @push('custom-style')
        <style>
            .sticky-top {

                /* For Safari */
                position: sticky;
                top: 0;
                z-index: 1000;
                /* Optional: keeps it above other content */
            }
        </style>
    @endpush

    <div class="row">
        <div class="col">



            <h5 class="card-title me-auto"> <i class="bx bx-book-content me-2"></i>
                {{ \App\Helper\story_annoucement($streak) }}


            </h5>


            <div class="row">
                <div class="col-3 d-noe">
                    <div class="card mb-4 most-engaged-tweet mt-4 bg-dar">

                        <div class="card-body ">

                            <div class="" style="border-right: 1px solid blck">
                                <ul class="list-unstyled align-items-center">

                                    @foreach ($timeline as $timelinePerWeek)
                                        <a href="{{ route('streak.generate-story-timeline', [
                                            'urlSlug' => $streak->url_slug,
                                            'startDate' => preg_replace('/[\s,]+/', '-', $timelinePerWeek[0]),
                                            'endDate' => preg_replace('/[\s,]+/', '-', $timelinePerWeek[1]),
                                        ]) }}"
                                            class="text-secondary">
                                            <li class="align-bottom mb-4 ">
                                                {{ $timelinePerWeek[0] }}
                                                <i class="bx bx-right-arrow-alt"> </i>
                                                {{ $timelinePerWeek[1] }}
                                            </li>
                                        </a>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-9  col-12 mx-auto mx-sm-auto">
                    @foreach ($streakTweets as $tweet)
                        <div class="card mb-4 most-engaged-tweet mt-4">
                            <div class="card-body ">
                                <div class="row ">

                                    <div class="col-10" style="border-left:1px solid rgba(124, 116, 116, 0.568);">

                                        <h5 class="">
                                            {{ $tweet->created_at->format('jS M, Y') }}
                                        </h5>
                                        <p>
                                            {{ $tweet->content }}

                                        </p>

                                        <div class="row">

                                            @foreach (\App\Helper\prepare_tweet_media($tweet->tweet_meida) as $media)
                                                <div class="col-6">
                                                    <img src="{{ $media . '?format=jpg&name=900x900' }}"
                                                        class="img-thumbnail rounded " width="" height="20px">

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach


                    <div class="m-4">


                        {{ $streakTweets->links() }}

                    </div>
                </div>

            </div>
        </div>

        <br />
        <br />

        {{-- <div class="card mb-4">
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
        </div> --}}


    </div>
@endsection
