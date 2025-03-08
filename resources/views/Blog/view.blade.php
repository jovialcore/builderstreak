@extends('layouts.guest')

@section('content')

@section('title', "$post->title");

<section id="pricing" class="py-5">
    <div class="container">
        <div class="mt-5">
            <h2 class="fw-bold text-center">{{ $post->title }}</h2>
            <p class="mt-2 text-muted">{!! $post->content !!}</p>

            <!-- Author Section -->
            <div class="mt-4 d-flex align-items-center">
                <img src="https://res.cloudinary.com/chidiebere/image/upload/v1741454461/Screenshot_from_2025-03-08_18-20-48_oqudz1.png"
                    alt="Author: Chidiebere" class="rounded-circle me-2"
                    style="width: 50px; height: 50px; object-fit: cover;">
                <div>
                    <p class="mb-1 "> <span class="fw-bold">Chidiebere, </span> created <a href="https://builderstreak.com"
                            target="_blank">builderstreak.com</a> & <a href="https://whatcompanystack.com"
                            target="_blank">whatcompanystack.com</a> </p>
                    <div>
                        <a href="https://x.com/jovial_core" target="_blank" class="me-2">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/twitter/twitter-original.svg"
                                alt="Twitter" width="20">
                        </a>
                        <a href="https://www.linkedin.com/in/chidieberechukwudi/" target="_blank" class="me-2">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linkedin/linkedin-original.svg"
                                alt="LinkedIn" width="20">
                        </a>
                        <a href="https://github.com/jovialcore" target="_blank">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg"
                                alt="GitHub" width="20">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
