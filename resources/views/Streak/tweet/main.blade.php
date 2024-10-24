@php

// I shouldn't be doing this here. should be done from the model ...
    $media = json_decode($tweet->entities, true);
    $mediaCount = isset($media['media']) ? count($media['media']) : 0;
@endphp

<div class="card most-engaged-tweet mt-3">
    <div class="card-body pb-0">
        <div class="row">
            <div class="col-12">
                <h5 class="">
                    {{ \Carbon\Carbon::parse($tweet->tweet_created_at)->format('jS M, Y') }}
                </h5>
                <p>
                    {!! $tweet->full_text !!}
                </p>

                <div class="image-grid {{ ['', 'single', 'double', 'triple', 'quad'][$mediaCount] ?? 'quad' }}">

                    @if ($mediaCount > 0)

                        @foreach (\App\Helper\prepare_tweet_media($media) as $media)
                            @if ($media['type'] == 'video')
                                @include('Streak.tweet.media.video')
                            @else
                                @include('Streak.tweet.media.image')
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if (isset($tweet['quoted_user_status']) && $tweet['quoted_user_status'] === 'from_user')
        @include('Streak.tweet.quote', ['tweet' => $tweet])
    @endif

    @if (isset($tweet['threads']))
        @include('Streak.tweet.thread', ['thread' => $tweet['threads']])
    @endif

</div>
