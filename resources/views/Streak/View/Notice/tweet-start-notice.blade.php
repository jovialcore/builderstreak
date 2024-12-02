@if ($streak->start_date > \Carbon\Carbon::now())
    <div class="alert alert-secondary " id="alert">
        <p class="mb-0 text-center" id="timin"> <i class="bx bx-error-circle text-warning"></i>
            You set your streak to start on
            {{ "$streak->start_date " . '( ' . \Carbon\Carbon::parse($streak->start_date)->diffForHumans() . ' )' }}.
            During these times, every thing you share with your hashtag, {{ $streak->hashtags }}, will appear here.
            <br>
            We will notify you before your streak starts !
        </p>


        {{-- <a href="{{ route('streak.fetcher') }}"> Test fetching  </a> --}}
    </div>
@else
    <div class="alert alert-secondary " id="alert">
        <h6 class="alert-heading mb-1" id="time-note">You are in time 🥳</h6>
        <p class="mb-0" id="timing">Time remaining: </p>
        {{-- <a class="btn btn-secondary btn-sm mt-3 disabled" id="tool-tipp"
        href="{{ route('streak.generate-story', $streak->url_slug) }}" style="color: white" ">Generate Streak Story 🤌
    </a> --}}



    {{-- <a href="{{ route('streak.fetcher') }}"> Test fetching  </a> --}}


        <a class="btn btn-secondary btn-sm mt-3 disable" id="tool-tipp"
            href="{{ route('streak.story', $streak->url_slug) }}" style="color: white" ">See Streak Story 🤌
                    </a>
                    <span style="vertical-align: bottom; cursor:pointer;" data-bs-toggle="tooltip" data-bs-offset="0,4"
                        data-bs-placement="top" data-bs-html="true"
                        >
                    </span>

    </div>
 @endif
