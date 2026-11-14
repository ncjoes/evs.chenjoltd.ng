@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="/">Home</a></li>
                        <li class="breadcrumb-item active">Blog</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <h3 class="mb-7 text-center">Our Blog</h3>

                    <nav class="nav justify-content-center mb-10">
                        <a class="nav-link @if(!$current_category) active @endif" href="{{route('blog.post.index')}}">All</a>
                        @foreach($post_categories as $post_category)
                            <a class="nav-link @if($post_category == $current_category) active @endif" href="{{route('blog.post.index',['category'=>$post_category])}}">
                                {{$post_category}}
                            </a>
                        @endforeach
                    </nav>

                </div>
            </div>
            <div class="row">
                @foreach($posts as $post)
                    <div class="col-12 col-md-6">

                        <div class="card mb-7">
                            <div class="badge badge-white card-badge">
                                <time class="text-uppercase" datetime="{{$post->published_at->format('Y-m-d')}}">{{date_for_humans($post->published_at)}}</time>
                            </div>

                            <img class="card-img-top" style="border: 1px solid #CCCCCC;" src="{{$post->cover_url}}" alt="...">

                            <div class="card-body px-0">

                                <h5>{{$post->title}}</h5>

                                <p class="mb-0 text-gray-500">
                                    {{$post->summary}}
                                </p>

                                <a class="btn btn-link stretched-link px-0 text-reset" href="{{$post->url}}">
                                    Read More <i class="fe fe-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row justify-content-center mt-7">
                        {{$posts->links()}}
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection