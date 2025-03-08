@extends('layouts.guest')

@section('content')
    <section id="pricing" class="py-5 " style="">
        <div class="container">
            <div class="mt-5">
                <h2 class="fw-bold text-center"> {{$post->title}}</h2>

                <p class="mt-2 text-muted ">{!! $post->content !!}</p>

            </div>

        </div>
    </section>
@endsection
