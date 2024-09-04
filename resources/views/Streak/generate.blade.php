@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col">

            <h5 class="card-title me-auto"> <i class="bx bx-book-content me-2"></i>Your Streak Journey and Summary</h5>


            <div class="row">
                <div class="col-3">
                    <div class="card mb-4 most-engaged-tweet mt-4 bg-dark">

                        <div class="card-body ">

                            <div class="" style="border-right: 1px solid blck">
                                <ul class="list-unstyled align-items-center">

                                    @foreach ($timeline as $timelinePerWeek)
                                        <a href="{{ route('streak.generate-story', [
                                            'urlSlug' => $streak->url_slug,
                                            'start_date' => $timelinePerWeek[0],
                                            'end_date' => $timelinePerWeek[1],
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

                <div class="col-9">
                    <div class="card mb-4 most-engaged-tweet mt-4">
                        <div class="card-body ">
                            <div class="row ">
                                @foreach ($streak->streakTweets as $tweet)
                                    <div class="col-10">

                                        {{-- <h5 class="">
                                {{ $timelinePerWeek[0] }}
                            </h5> --}}
                                        <p>
                                            {{ $tweet->content }}

                                        </p>

                                        <div class="row">

                                            @foreach (\App\Helper\prepare_tweet_media($tweet->tweet_meida) as $media)
                                                <div class="col-4">
                                                    <img src="{{ $media . '?format=jpg&name=900x900' }}"
                                                        class="img-thumbnail rounded " width="300px" height="20px">

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>timelineTweet
                                @endforeach
                            </div>
                        </div>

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
