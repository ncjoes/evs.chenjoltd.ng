@extends('layouts.customer')

@section('main')
    <!-- BREADCRUMB -->
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item">
                            <a class="text-gray-400" href="{{route('shop.home')}}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">My Account - Wishlist</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <section class="pt-7 pb-12">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="mb-10">My Account - Wishlist</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-3">
                    @include('_components.account-nav')
                </div>
                <div class="col-12 col-md-9 col-lg-8 offset-lg-1">

                    <!-- Products -->
                    <div class="row">

                        @foreach($wishList as $product)
                            <div class="col-6 col-md-4">
                                <div class="card mb-7">
                                    <div class="card-img">
                                        <button class="btn btn-xs btn-circle btn-white-primary card-action card-action-right">
                                            <i class="fe fe-x"></i>
                                        </button>

                                        <!-- Button -->
                                        <button class="btn btn-xs btn-block btn-dark card-btn" data-toggle="modal" data-target="#modalProduct">
                                            <i class="fe fe-eye mr-2 mb-1"></i> Quick View
                                        </button>

                                        <!-- Image -->
                                        <img class="card-img-top" src="{{$product->photo1_url}}" alt="{{$product->uuid}}">
                                    </div>

                                    <!-- Body -->
                                    <div class="card-body font-weight-bold text-center">
                                        <a class="text-body" href="{{$product->public_url}}">{{$product->name}}</a> <br>
                                        <span class="text-muted">{{$product->getPrizeStr()}}</span>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    <!-- Pagination -->
                    <nav class="d-flex justify-content-center justify-content-md-end">
                        {{$wishList->links()}}
                    </nav>

                </div>
            </div>
        </div>
    </section>
@endsection