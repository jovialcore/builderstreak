@extends('layouts.guest')

@section('content')
    <section id="pricing" class="py-5 mt-5">
        <div class="container blog">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Blog</h2>
                <p class="text-muted">Keep a record of your building journey with us.</p>
            </div>

            @foreach ($allBlogPost as $post)
                <div class="col-md-12 p-4 bg-light mt-3 position-relative">
                    <div class="d-sm-flex d-inline align-items-center " style="border: 3px">
                        <h3 class="fw-bold mb-0"> {{ $post->title }}</h3>
                        <span class="ms-auto ms-sm-3 text-muted"> {{ $post->created_at->diffForHumans() }}</span>
                    </div>

                    <!-- Shorten the content and add ellipsis -->
                    <p class="mt-2 text-muted">
                        {!! Illuminate\Support\Str::limit($post->content, 100, '...') !!}
                    </p>

                    <a class="stretched-link" href="{{ route('blog.post', $post) }}"></a>
                </div>
            @endforeach
        </div>
    </section>
@endsection
