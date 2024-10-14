@php
    $quotedStatus = json_decode($tweet['quoted_status'], true);
    $mediaCount = isset($quotedStatus['entities']['media']) ? count($quotedStatus['entities']['media']) : 0;
@endphp
<div class="quoted-tweet">
    <h6 class="mb-2">Quoted Tweet</h6>
    <p>
        {!! $quotedStatus['full_text'] !!}
    </p>
    <div class="image-grid {{ ['', 'single', 'double', 'triple', 'quad'][$mediaCount] ?? 'quad' }}">
        @if ($mediaCount > 0)
            @foreach ($quotedStatus['entities']['media'] as $media)
                @if ($media['type'] == 'video')
                    @include('Streak.tweet.media.video')
                @else
                    @include('Streak.tweet.media.image')
                @endif
            @endforeach
        @endif
    </div>
</div>
