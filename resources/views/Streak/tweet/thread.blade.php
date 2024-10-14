@php
    $threads = json_decode($thread, true);
@endphp

<div class="thread-container mt-4">
     <h6 class="ps-3"> Subsequent Thread </h6>
    @foreach ($threads as $thread)
        <div class="thread-tweet">
            <p>
                {!! $thread['full_text'] !!}
            </p>
            @php
                $mediaCount = isset($thread['entities']['media']) ? count($thread['entities']['media']) : 0;
            @endphp
            <div class="image-grid {{ ['', 'single', 'double', 'triple', 'quad'][$mediaCount] ?? 'quad' }}">
                @if ($mediaCount > 0)
                    @foreach ($thread['entities']['media'] as $media)
                        <div class="image-item">
                            <img src="{{ $media['media_url_https'] }}" class="img-fluid" onclick="expandImage(this.src)">
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    @endforeach
</div>
