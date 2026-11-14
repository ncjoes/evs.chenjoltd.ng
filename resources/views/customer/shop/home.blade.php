@extends('layouts.customer')

@section('main')

    @include('_components.promo-strip')

    <!-- CATEGORIES -->
    <section>
        <div class="row no-gutters d-block d-lg-flex flickity flickity-lg-none" data-flickity='{"watchCSS": true}'>

            @foreach($featuredCategories as $category)
                <div class="col-12 col-md-6 col-lg-4 d-flex flex-column bg-cover" style="background-image: url({{$category->photo_url}});">
                    <div class="card bg-dark-5 bg-hover text-white text-center" style="min-height: 470px;">
                        <div class="card-body mt-auto mb-n11 py-8">
                            <!-- Heading -->
                            <h1 class="mb-0 font-weight-bolder">{{$category->name}}</h1>
                            <p class="lead">{{$category->description}}</p>
                        </div>
                        <div class="card-body mt-auto py-8">
                            <!-- Button -->
                            <a class="btn btn-white stretched-link" href="{{$category->public_url}}">
                                Shop {{$category->name}} <i class="fe fe-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- FEATURES -->
    <section class="pt-7">
        @include('_components.features-strip', ['fs_strip_classes' => ' pb-7 border-bottom'])
    </section>

    <section class="pt-12">
        <div class="container">
            @include('_components.product-search-form')
        </div>
    </section>

    <!-- TOP SELLERS -->
    <section class="py-12">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                    <!-- Heading -->
                    <h2 class="mb-4 text-center mb-7">Top month Sellers</h2>
                </div>
            </div>
            <div class="row">
                @foreach($topProducts as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('_components.product-card')
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-12">
                    <!-- Link  -->
                    <div class="mt-7 text-center">
                        <a class="btn btn-dark" href="{{route('shop.product.index')}}">Discover More <i class="fe fe-arrow-right ml-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(false)
        <section class="py-13 bg-cover" style="background-image: url(/assets/img/covers/cover-4.jpg); background-size: contain !important;">
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-12 col-md-8 col-lg-6">

                        <!-- Heading -->
                        <h3 class="mb-7">
                            Get -5% from <br/>Christmas & New Year Sales
                        </h3>

                        <!-- Counter -->
                        <div class="d-flex mb-9" data-countdown data-date="Jan 7, 2022 23:59:59">
                            <div class="text-center">
                                <div class="font-size-h1 font-weight-bolder text-primary" data-days>00</div>
                                <div class="heading-xxs text-muted">Days</div>
                            </div>
                            <div class="px-1 px-md-4">
                                <div class="font-size-h2 font-weight-bolder text-primary">:</div>
                            </div>
                            <div class="text-center">
                                <div class="font-size-h1 font-weight-bolder text-primary" data-hours>00</div>
                                <div class="heading-xxs text-muted">Hours</div>
                            </div>
                            <div class="px-1 px-md-4">
                                <div class="font-size-h2 font-weight-bolder text-primary">:</div>
                            </div>
                            <div class="text-center">
                                <div class="font-size-h1 font-weight-bolder text-primary" data-minutes>00</div>
                                <div class="heading-xxs text-muted">Minutes</div>
                            </div>
                            <div class="px-1 px-md-4">
                                <div class="font-size-h2 font-weight-bolder text-primary">:</div>
                            </div>
                            <div class="text-center">
                                <div class="font-size-h1 font-weight-bolder text-primary" data-seconds>00</div>
                                <div class="heading-xxs text-muted">Seconds</div>
                            </div>
                        </div>

                        <!-- Button -->
                        <a class="btn btn-dark" href="{{route('shop.product.index')}}">
                            Shop Now <i class="fe fe-arrow-right ml-2"></i>
                        </a>

                    </div>
                </div>
            </div>
        </section>
    @endif

    @if(count($recentReviews))
        <section class="py-12">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center">

                        <h6 class="heading-xxs mb-3 text-gray-400">What buyers say</h6>
                        <h2 class="mb-10">Latest buyers Reviews</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">

                        <!-- Slider -->
                        <div data-flickity='{"pageDots": true}'>
                            @foreach($recentReviews as $review)
                                <div class="col-12 col-sm-8 col-md-6 col-lg-4">

                                    <div class="card-lg card border">
                                        <div class="card-body">

                                            <div class="row align-items-center mb-6">
                                                <div class="col-4">
                                                    <img src="{{$review->product->photo1_url}}" alt="..." class="img-fluid">
                                                </div>
                                                <div class="col-8 ml-n2">
                                                    <a class="font-size-xs text-muted" href="{{$review->product->category->public_url}}">
                                                        {{$review->product->category->name}}
                                                    </a>

                                                    <!-- Heading -->
                                                    <a class="d-block font-weight-bold text-body" href="{{$review->product->public_url}}">
                                                        {{$review->product->name}}
                                                    </a>

                                                    <!-- Rating -->
                                                    <div class="rating font-size-xxs text-warning" data-value="{{$review->score}}">
                                                        <div class="rating-item">
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                        <div class="rating-item">
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                        <div class="rating-item">
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                        <div class="rating-item">
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                        <div class="rating-item">
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <!-- Blockquote -->
                                            <blockquote class="mb-0">
                                                <p class="text-muted">{{$review->content}}</p>
                                                <footer class="font-size-xs text-muted">
                                                    {{$review->reviewer_name}},
                                                    <time datetime="{{$review->created_at->format('Y-m-d')}}">{{date_for_humans($review->created_at)}}</time>
                                                </footer>
                                            </blockquote>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if(count($recentPosts))
        <section class="py-12 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="mb-3">Our Blog</h2>

                        <p class="mb-10 font-size-lg text-gray-500">Get Product Reviews, Insider Previews and Updates on Promo Offers.</p>
                    </div>
                </div>
                <div class="row mx-n1 mb-10">

                    @php $count = 0 @endphp
                    @foreach($recentPosts as $post)
                        <div class="col-6 col-md-4">

                            <div class="card mb-7 mb-md-0 p-1">
                                <img src="{{$post->cover_url}}" alt="Post Thumbnail Image" class="card-img-top">

                                <div class="badge badge-white card-badge card-badge-left text-uppercase">
                                    <time datetime="{{$post->published_at->format('Y-m-d')}}">{{date_for_humans($post->published_at)}}</time>
                                </div>

                                <div class="card-body px-2 py-7">
                                    <h6 class="mb-3 h6">{{$post->title}}</h6>

                                    <a class="btn btn-link px-0 text-body" href="{{$post->url}}">Read more <i class="fe fe-arrow-right ml-2"></i></a>
                                </div>

                            </div>
                        </div>
                        @php $count += 1 @endphp
                        @if($count >= 3)
                            @break
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
    @endif

    @if(count($brands_with_photos))
        <section class="py-12 bg-white">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <!-- Heading -->
                        <h2 class="mb-10">Brands and Partners</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div data-flickity='{"pageDots": false}'>
                            @foreach($brands_with_photos as $brand)
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
                                    <img src="{{$brand->photo_url}}" alt="{{$brand->name}}" class="img-fluid mb-7 mb-md-0">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

@endsection
