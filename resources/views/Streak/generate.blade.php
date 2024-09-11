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

            .image-grid {
                display: grid;
                gap: 10px;
                margin-bottom: 15px;
            }

            .image-grid.single {
                grid-template-columns: 1fr;
            }

            .image-grid.double {
                grid-template-columns: 1fr 1fr;
            }

            .image-grid.triple {
                grid-template-columns: 1fr 1fr;
            }

            .image-grid.triple .image-item:last-child {
                grid-column: span 2;
            }

            .image-grid.quad {
                grid-template-columns: 1fr 1fr;
            }

            .image-item {
                aspect-ratio: 16 / 9;
                overflow: hidden;
                border-radius: 8px;
            }

            .image-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            @media (max-width: 576px) {
                .image-grid {
                    gap: 5px;
                }

                .image-item {
                    aspect-ratio: 4 / 3;
                }
            }

            .quoted-tweet {
                border: 1px solid #e1e8ed;
                border-radius: 12px;
                margin-top: 10px;
                margin-bottom: 10px;
                padding: 10px;
                background-color: rgba(0, 0, 0, 0.02);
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
                        @include('Streak.tweet.main')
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

    @push('scripts')
        <script>
            function expandImage(src) {
                const modal = document.createElement('div');
                modal.style.position = 'fixed';
                modal.style.top = '0';
                modal.style.left = '0';
                modal.style.width = '100%';
                modal.style.height = '100%';
                modal.style.backgroundColor = 'rgba(0,0,0,0.8)';
                modal.style.display = 'flex';
                modal.style.justifyContent = 'center';
                modal.style.alignItems = 'center';
                modal.style.zIndex = '1050';

                const img = document.createElement('img');
                img.src = src;
                img.style.maxWidth = '90%';
                img.style.maxHeight = '90%';
                img.style.objectFit = 'contain';

                modal.appendChild(img);
                document.body.appendChild(modal);

                modal.onclick = function() {
                    document.body.removeChild(modal);
                };
            }
        </script>
    @endpush
@endsection
