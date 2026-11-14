@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="/">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('blog.post.index')}}">Blog</a></li>
                        <li class="breadcrumb-item active">{{$post->title}}</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <article class="pt-7">

        <!-- HEADER -->
        <header class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="mb-3">{{$post->title}}</h3>

                    <p class="mb-0 text-muted">
                        @if($post->author_name) By {{$post->author_name}} @endif @if($post->category) in {{$post->category}} / @endif {{date_for_humans($post->published_at)}}
                    </p>

                </div>
            </div>
        </header>

        <!-- Image -->
        <section class="pt-10">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <img class="img-fluid" src="{{$post->cover_url}}" alt="...">
                    </div>
                </div>
            </div>
        </section>

        <!-- Content -->
        <section class="pt-10">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 font-size-lg text-gray-500">
                        {!! $post->content !!}
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="py-10">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-12 text-center">

                        @foreach($post->tags as $tag)
                            <a class="btn btn-xs btn-outline-border font-weight-normal text-gray-500 mr-3 mb-3" href="#!">
                                {{$tag}}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-center">

                        <!-- Buttons -->
                        <a class="btn btn-facebook mr-3 mb-3" href="#!">
                            <i class="fab fa-facebook-f mr-2"></i> Share on Facebook
                        </a>
                        <a class="btn btn-twitter mr-3 mb-3" href="#!">
                            <i class="fab fa-twitter mr-2"></i> Share on Twitter
                        </a>
                        <a class="btn btn-pinterest mr-3 mb-3" href="#!">
                            <i class="fab fa-pinterest-p mr-2"></i> Share on Pinterest
                        </a>
                        <a class="btn btn-linkedin mr-3 mb-3" href="#!">
                            <i class="fab fa-linkedin-in mr-2"></i> Share on LinkedIn
                        </a>

                    </div>
                </div>
            </div>
        </footer>

    </article>


    @if(count($recentPosts) > 1)
        <section class="pb-12">
            <div class="container">
                <div class="row align-items-center mb-10">
                    <div class="col-12">
                        <h2 class="mb-4 mb-sm-0 text-center">Latest in Blog</h2>
                    </div>
                </div>
                <div class="row">
                    @php $current_post = $post; $count = 0 @endphp
                    @foreach($recentPosts as $post)
                        @if(!$current_post->is($post))
                            <div class="col-12 col-md-4">

                                <div class="card mb-7 mb-md-0">
                                    <img src="{{$post->cover_url}}" alt="Post Thumbnail Image" class="card-img-top">

                                    <div class="badge badge-white card-badge card-badge-left text-uppercase">
                                        <time datetime="{{$post->published_at->format('Y-m-d')}}">{{date_for_humans($post->published_at)}}</time>
                                    </div>

                                    <div class="card-body px-0 py-7">
                                        <h6 class="mb-3">{{$post->title}}</h6>

                                        <p class="mb-2">
                                            {{clamp($post->summary, 400)}}
                                        </p>

                                        <a class="btn btn-link px-0 text-body" href="{{$post->url}}">Read more <i class="fe fe-arrow-right ml-2"></i></a>
                                    </div>

                                </div>
                            </div>
                            @php $count += 1 @endphp
                        @endif
                        @if($count >= 3)
                            @break
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection