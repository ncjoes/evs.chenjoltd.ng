@extends('layouts.customer')

@section('main')
    <!-- BREADCRUMB -->
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{$product->category->public_url}}">{{$product->category->name}}</a></li>
                        <li class="breadcrumb-item active">{{$product->name}}</li>
                    </ol>
                </div>
            </div>
        </div>
    </nav>

    <!-- PRODUCT -->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-12 col-md-6">

                            <div class="card">
                                @if($product->hasBadge())
                                    <div class="badge badge-primary card-badge text-uppercase">
                                        {{$product->badge}}
                                    </div>
                                @endif

                                <div class="mb-4" data-flickity='{"draggable": false, "fade": true}' id="productSlider">
                                    <a href="{{$product->photo1_url}}" data-fancybox><img src="{{$product->photo1_url}}" alt="..." class="card-img-top"></a>
                                    <a href="{{$product->photo2_url}}" data-fancybox><img src="{{$product->photo2_url}}" alt="..." class="card-img-top"></a>
                                    @foreach($product->getMedia() as $media)
                                        <a href="{{$media->getFullUrl()}}" data-fancybox><img src="{{$media->getFullUrl()}}" alt="..." class="card-img-top"></a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flickity-nav mx-n2 mb-10 mb-md-0" data-flickity='{"asNavFor": "#productSlider", "contain": true, "wrapAround": false}'>
                                <div class="col-12 px-2" style="max-width: 113px;">
                                    <div class="embed-responsive embed-responsive-1by1 bg-cover" style="background-image: url({{$product->photo1_url}});"></div>
                                </div>
                                <div class="col-12 px-2" style="max-width: 113px;">
                                    <div class="embed-responsive embed-responsive-1by1 bg-cover" style="background-image: url({{$product->photo2_url}});"></div>
                                </div>

                                @foreach($product->getMedia() as $media)
                                    <div class="col-12 px-2" style="max-width: 113px;">
                                        <div class="embed-responsive embed-responsive-1by1 bg-cover" style="background-image: url({{$media->getFullUrl()}});"></div>
                                    </div>
                                @endforeach

                            </div>

                        </div>
                        <div class="col-12 col-md-6 pl-lg-10">
                            <div class="row mb-1">
                                <div class="col">
                                    <a class="text-muted" href="{{$product->category->public_url}}">{{$product->category->name}}</a>
                                </div>
                                <div class="col-auto">
                                    <div class="rating font-size-xs text-dark" data-value="{{$product->getRating()}}">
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

                                    <a class="font-size-sm text-reset ml-2" href="#reviews">
                                        Reviews ({{$product->reviews()->count()}})
                                    </a>

                                </div>
                            </div>

                            <!-- Heading -->
                            <h3 class="mb-2">{{$product->name}}</h3>

                            <!-- Price -->
                            <div class="mb-7">
                                <!--<p class="lead text-center alert alert-info">Kindly contact us for current pricing information.</p>-->

                                <span class="ml-1 font-size-h5 font-weight-bolder text-primary">{{$product->getPrizeStr()}}</span>
                                <!--
                                <span class="font-size-lg font-weight-bold text-gray-350 text-decoration-line-through">{{$product->getPrizeStr()}}</span>
                                <span class="font-size-sm ml-1">(In Stock)</span>
                                -->
                            </div>

                            <!-- Form -->
                            <form class="ajax-form-add-to-cart" method="post" action="{{route('shop.cart.add-item')}}" onsubmit="return false;">
                                <input type="hidden" name="product_id" value="{{$product->id}}">

                                <div class="form-row mb-7">
                                    <div class="col-12 col-lg">
                                        <input name="quantity" type="number" class="form-control mb-2"
                                               value="{{array_key_exists($product->id, $shoppingCart->products) ? $shoppingCart->products[$product->id] : 1}}"/>
                                    </div>
                                    <div class="col-12 col-lg">

                                        <!-- Submit -->
                                        @if(array_key_exists($product->id, $shoppingCart->products))
                                            <a href="{{route('shop.cart.view')}}" class="btn btn-block btn-primary mb-2">
                                                View Cart <i class="fe fe-shopping-cart ml-2"></i>
                                            </a>
                                        @else
                                            <button type="submit" class="btn btn-block btn-dark mb-2">
                                                Add to Cart <i class="fe fe-shopping-cart ml-2"></i>
                                            </button>
                                        @endif

                                    </div>
                                    <div class="col-12 col-lg-auto">
                                        <!-- Wishlist -->
                                        <button type="button" class="btn btn-outline-dark btn-block mb-2" data-toggle="button">
                                            Wishlist <i class="fe fe-heart ml-2"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Text -->
                                <!--
                                <p>
                                    <span class="text-gray-500">Is your size/color sold out?</span>
                                    <a class="text-reset text-decoration-underline" data-toggle="modal" href="product.html#modalWaitList">Join the Wait List!</a>
                                </p>
                                -->

                                <!-- Share -->
                                <p class="mb-0">
                                    <span class="mr-4">Share:</span>
                                    <a class="btn btn-xxs btn-circle btn-light font-size-xxxs text-gray-350" href="#!">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a class="btn btn-xxs btn-circle btn-light font-size-xxxs text-gray-350" href="#!">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a class="btn btn-xxs btn-circle btn-light font-size-xxxs text-gray-350" href="#!">
                                        <i class="fab fa-pinterest-p"></i>
                                    </a>
                                </p>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESCRIPTION -->
    <section class="pt-11">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Nav -->
                    <div class="nav nav-tabs nav-overflow justify-content-start justify-content-md-center border-bottom">
                        <a class="nav-link active" data-toggle="tab" href="#descriptionTab">
                            Description
                        </a>
                        <a class="nav-link" data-toggle="tab" href="#shippingTab">
                            Shipping & Return
                        </a>
                    </div>

                    <!-- Content -->
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="descriptionTab">
                            <div class="row justify-content-center py-9">
                                <div class="col-12 col-lg-10 col-xl-8">
                                    <div class="row">
                                        <div class="col-12 mb-5">
                                            {!! $product->description !!}
                                        </div>
                                        <div class="col-12 col-md-6">

                                            <!-- List -->
                                            <ul class="list list-unstyled mb-md-0 text-gray-500">
                                                <li>Brand: <strong class="text-body">{{$product->brand->name}}</strong></li>
                                                <li>Year Manufactured: <strong class="text-body">{{$product->manufacture_year}}</strong></li>
                                                <li>Weight: <strong class="text-body">{{$product->weight}} KG</strong></li>
                                                <li>Dimensions: <strong class="text-body">{{$product->dimensions}}</strong></li>
                                                <li>In Stock: <strong class="text-body">Yes</strong></li>
                                            </ul>

                                        </div>
                                        <div class="col-12 col-md-6">

                                            <!-- List -->
                                            <ul class="list list-unstyled mb-0">
                                                @foreach($product->getMetas() as $key => $value)
                                                    @if(strlen($key)>1)
                                                        <li>{{ucfirst(str_replace('_', ' ', $key))}}: <strong class="text-body">{{$value}}</strong></li>
                                                    @endif
                                                @endforeach
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="shippingTab">
                            <div class="row justify-content-center py-9">
                                <div class="col-12 col-lg-10 col-xl-8">

                                    <!--
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-hover">
                                            <thead>
                                            <tr>
                                                <th class="no-wrap">Shipping Options</th>
                                                <th class="no-wrap">Delivery Time</th>
                                                <th class="text-nowrap">Price</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td class="text-nowrap">Standard Shipping</td>
                                                <td class="text-nowrap">Delivery in 5 - 7 working days</td>
                                                <td class="text-nowrap">$8.00</td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap">Express Shipping</td>
                                                <td class="text-nowrap">Delivery in 3 - 5 working days</td>
                                                <td class="text-nowrap">$12.00</td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap">1 - 2 day Shipping</td>
                                                <td class="text-nowrap">Delivery in 1 - 2 working days</td>
                                                <td class="text-nowrap">$12.00</td>
                                            </tr>
                                            <tr>
                                                <td class="text-nowrap">Free Shipping</td>
                                                <td>
                                                    Living won't the He one every subdue meat replenish
                                                    face was you morning firmament darkness.
                                                </td>
                                                <td class="text-nowrap">$0.00</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    -->

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- SIMILAR PRODUCTS -->
    <section class="pt-11">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Heading -->
                    <h4 class="mb-10 text-center">You might also like</h4>

                    <!-- Items -->
                    <div class="row">

                        @foreach($similar_products as $_product)
                            <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                                @include('_components.product-card',['product'=>$_product])
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- REVIEWS -->
    <!--
    <section class="pt-9 pb-11" id="reviews">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <h4 class="mb-10 text-center">Customer Reviews</h4>

                    <div class="row align-items-center">
                        <div class="col-12 col-md-auto">
                            <div class="dropdown mb-4 mb-md-0">
                                <a class="dropdown-toggle text-reset" data-toggle="dropdown" href="#">
                                    <strong>Sort by: Newest</strong>
                                </a>

                                <div class="dropdown-menu mt-3">
                                    <a class="dropdown-item" href="#!">Newest</a>
                                    <a class="dropdown-item" href="#!">Oldest</a>
                                </div>
                            </div>

                        </div>
                        <div class="col-12 col-md text-md-center">

                            <div class="rating text-dark h6 mb-4 mb-md-0" data-value="{{$product->getRating()}}">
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

                            <strong class="font-size-sm ml-2">Reviews ({{$product->reviews()->count()}})</strong>
                        </div>
                        <div class="col-12 col-md-auto">

                            <a class="btn btn-sm btn-dark" data-toggle="collapse" href="#reviewForm">Write Review</a>
                        </div>
                    </div>

                    <div class="collapse" id="reviewForm">
                        <hr class="my-8">

                        <form>
                            <div class="row">
                                <div class="col-12 mb-6 text-center">

                                    <p class="mb-1 font-size-xs">Score:</p>

                                    <div class="rating-form">
                                        <input class="rating-input" type="range" min="1" max="5" value="5">

                                        <div class="rating h5 text-dark" data-value="5">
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
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label class="sr-only" for="reviewName">Your Name:</label>
                                        <input class="form-control form-control-sm" id="reviewName" type="text" placeholder="Your Name *" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label class="sr-only" for="reviewEmail">Your Email:</label>
                                        <input class="form-control form-control-sm" id="reviewEmail" type="email" placeholder="Your Email *" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="sr-only" for="reviewTitle">Review Title:</label>
                                        <input class="form-control form-control-sm" id="reviewTitle" type="text" placeholder="Review Title *" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="sr-only" for="reviewText">Review:</label>
                                        <textarea class="form-control form-control-sm" id="reviewText" rows="5" placeholder="Review *" required></textarea>
                                    </div>
                                </div>

                                <div class="col-12 text-center">
                                    <button class="btn btn-outline-dark" type="submit">Post Review</button>
                                </div>
                            </div>
                        </form>
                    </div>


                    <div class="mt-8">

                        @foreach($reviews as $review)
        <div class="review">
            <div class="review-body">
                <div class="row">
                    <div class="col-12 col-md-auto">
                        <div class="avatar avatar-xxl mb-6 mb-md-0">
                            <span class="avatar-title rounded-circle"><i class="fa fa-user"></i></span>
                        </div>
                    </div>
                    <div class="col-12 col-md">

                        <div class="row mb-6">
                            <div class="col-12">
                                <div class="rating font-size-sm text-dark" data-value="{{$review->score}}">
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

                                                <div class="col-12">
                                                    <span class="font-size-xs text-muted">
                                                        {{$review->reviewer_name}},
                                                        <time datetime="{{$review->created_at->format('Y m d')}}">{{$review->created_at->format('d M Y')}}</time>
                                                    </span>
                                                </div>
                                            </div>

                                            <p class="mb-2 font-size-lg font-weight-bold">{{$review->title}}</p>

                                            <p class="text-gray-500">
                                                {{$review->content}}
                </p>

                <div class="row align-items-center">
                    <div class="col-auto d-none d-lg-block">
                        <p class="mb-0 font-size-sm">Was this review helpful?</p>
                    </div>

                    <div class="col-auto ml-auto">
                        <div class="rate">
                            <a class="rate-item" data-toggle="vote" data-count="3" href="#" role="button">
                                <i class="fe fe-thumbs-up"></i>
                            </a>
                            <a class="rate-item" data-toggle="vote" data-count="0" href="#" role="button">
                                <i class="fe fe-thumbs-down"></i>
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endforeach
            </div>

            <nav class="d-flex justify-content-center mt-9">
                <ul class="pagination pagination-sm text-gray-400">
                    <li class="page-item">
                        <a class="page-link page-link-arrow" href="#">
                            <i class="fa fa-caret-left"></i>
                        </a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link page-link-arrow" href="#">
                            <i class="fa fa-caret-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>
</div>
</section>
-->

    <section class="bg-light py-9">
        @include('_components.features-strip')
    </section>
@endsection