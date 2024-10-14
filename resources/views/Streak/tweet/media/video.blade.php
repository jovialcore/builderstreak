<div class="video-item">
    <video controls class="video-fluid">

        <source src="{{ $media['video_info']['variants'][2]['url'] }}" type="video/mp4">

        Your browser does not support the video tag

    </video>

    <div class="video-overlay" onclick="modalForVideo('{{ $media['video_info']['variants'][2]['url'] }}')">
        <div class="play-icon"> </div>
    </div>



</div>
