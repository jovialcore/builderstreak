@extends('layouts.app')
@section('content')
    @push('custom-style')
        <style>
            .sticky-top {
                position: sticky;
                top: 0;
                z-index: 1000;
            }

            .image-grid {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                margin-bottom: 15px;
            }

            .image-item,
            .video-item {
                overflow: hidden;
                border-radius: 8px;
                flex: 0 0 auto;
                position: relative;
            }

            .image-item img,
            .video-item video {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .video-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.3);
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .play-icon {
                width: 50px;
                height: 50px;
                background-color: rgba(255, 255, 255, 0.8);
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .play-icon::before {
                content: '';
                width: 0;
                height: 0;
                border-top: 10px solid transparent;
                border-bottom: 10px solid transparent;
                border-left: 15px solid #000;
                margin-left: 5px;
            }

            .quoted-tweet {
                border-left: 1px solid #ADD8E6;
                margin-left: 50px;
                margin-top: 10px;
                margin-bottom: 10px;
                padding: 10px;
            }

            .thread-tweet {
                border-left: 1px solid #0d0f1121;
                margin-left: 20px;
                margin-top: 10px;
                margin-bottom: 10px;
                padding: 10px;
            }

            .video-fluid {
                object-fit: cover;
            }

            /* Tablet and Desktop */
            @media (min-width: 577px) {
                .image-grid {
                    flex-wrap: nowrap;
                    overflow-x: auto;
                }

                .image-grid.single .image-item,
                .image-grid.single .video-item {
                    width: 100%;
                    height: 300px;
                }

                .image-grid.double .image-item,
                .image-grid.double .video-item,
                .image-grid.triple .image-item,
                .image-grid.triple .video-item {
                    flex: 1;
                    height: 300px;
                }

                .image-grid.quad .image-item,
                .image-grid.quad .video-item {
                    width: calc(25% - 7.5px);
                    aspect-ratio: 16 / 9;
                }
            }

            /* Mobile */
            @media (max-width: 576px) {
                .quoted-tweet {
                    margin-left: 35px;
                }

                .image-grid {
                    gap: 5px;
                }

                .image-item,
                .video-item {
                    width: calc(50% - 5px);
                    aspect-ratio: 4 / 3;
                }

                .image-grid.single .image-item,
                .image-grid.single .video-item {
                    width: 100%;
                }

                .image-grid.triple .image-item:last-child,
                .image-grid.triple .video-item:last-child {
                    width: 100%;
                }

                .video-item {
                    max-width: 100%;
                    height: auto;
                }

                .play-icon {
                    width: 40px;
                    height: 40px;
                }

                .play-icon::before {
                    border-top: 8px solid transparent;
                    border-bottom: 8px solid transparent;
                    border-left: 12px solid #000;
                }
            }

            /* Tablet */
            @media (min-width: 577px) and (max-width: 992px) {
                .video-item {
                    max-width: 70%;
                    height: auto;
                }
            }
        </style>
    @endpush

    <div class="row">
        <div class="col float">

            <div class="d-inline-block float-end">
                <form action="{{ route('streak.make-sharable') }}" method="post">
                    @csrf

                    <input type="hidden" name="urlSlug" value="{{ request()->urlSlug }}">
                    <button class="btn btn-secondary px-3" role="button"> <i class=" me-2 bx bx-lock"></i> share </button>
                </form>
            </div>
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
                                            'startDate' => preg_replace('/[\s,]+/', '-', $timelinePerWeek['start_date']),
                                            'endDate' => preg_replace('/[\s,]+/', '-', $timelinePerWeek['end_date']),
                                        ]) }}"
                                            class="text-secondary">
                                            <li class="align-bottom mb-4 ">
                                                {{ $timelinePerWeek['start_date'] }}
                                                <i class="bx bx-right-arrow-alt"> </i>
                                                {{ $timelinePerWeek['end_date'] }}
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


            function modalForVideo(src) {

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

                const video = document.createElement('video');
                video.src = src;
                video.controls = true;
                video.autoplay = true;
                video.style.maxWidth = '90%';
                video.style.maxHeight = '90%';

                // Append the video to the modal
                modal.appendChild(video);

                // Append the modal to the document body
                document.body.appendChild(modal);

                modal.onclick = function() {
                    document.body.removeChild(modal);
                };
            }
        </script>
    @endpush
@endsection
