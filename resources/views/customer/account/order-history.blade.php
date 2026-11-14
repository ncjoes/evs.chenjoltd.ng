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
                        <li class="breadcrumb-item active">My Account - Order History</li>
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
                    <h3 class="mb-10">My Account</h3>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-3">
                    @include('_components.account-nav')
                </div>
                <div class="col-12 col-md-9 col-lg-8 offset-lg-1">

                    @if(count($orders))
                        @foreach($orders as $order)
                            <div class="card card-lg mb-5 border">
                                <div class="card-body pb-0">

                                    <div class="card card-sm">
                                        <div class="card-body bg-light">
                                            <div class="row">
                                                <div class="col-6 col-lg-3">
                                                    <h6 class="heading-xxxs text-muted">Order No:</h6>
                                                    <p class="mb-lg-0 font-size-sm font-weight-bold">
                                                        {{$order->uuid}}
                                                    </p>
                                                </div>
                                                <div class="col-6 col-lg-3">
                                                    @include('_components.order-status')
                                                </div>
                                                <div class="col-6 col-lg-3">
                                                    <h6 class="heading-xxxs text-muted">Status:</h6>
                                                    <p class="mb-0 font-size-sm font-weight-bold">
                                                        {{$order->getStatusStr()}}
                                                    </p>
                                                </div>
                                                <div class="col-6 col-lg-3">
                                                    <h6 class="heading-xxxs text-muted">Order Amount:</h6>
                                                    <p class="mb-0 font-size-sm font-weight-bold">
                                                        {{$order->getNetTotalStr()}}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer">
                                    <div class="row align-items-center">
                                        <div class="col-12 col-lg-6">
                                            <div class="form-row mb-4 mb-lg-0">
                                                @php $order_items_count = $order->products()->count() @endphp
                                                @foreach($order->products as $product)
                                                    @if($loop->iteration == 4)
                                                        @if(($extra = $order_items_count - 3) > 1 )
                                                            <div class="col-3">
                                                                <div class="embed-responsive embed-responsive-1by1 bg-light">
                                                                    <a class="embed-responsive-item embed-responsive-item-text text-reset" href="{{$order->details_url}}">
                                                                        <div class="font-size-xxs font-weight-bold">
                                                                            +{{$extra}} <br> more
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="col-3">
                                                                <div class="embed-responsive embed-responsive-1by1 bg-cover"
                                                                     style="background-image: url({{$product->photo1_url}});"></div>
                                                            </div>
                                                        @endif
                                                        @break
                                                    @else
                                                        <div class="col-3">
                                                            <div class="embed-responsive embed-responsive-1by1 bg-cover" style="background-image: url({{$product->photo1_url}});">
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-6">
                                            <div class="form-row">
                                                <div class="col-6">
                                                    <a class="btn btn-sm btn-block btn-outline-dark" href="{{$order->details_url}}">
                                                        Order Details
                                                    </a>
                                                </div>
                                                <div class="col-6">
                                                    <a class="btn btn-sm btn-block btn-outline-dark" href="{{$order->courier->tracking_url}}" target="_blank">
                                                        Track order
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <h6 class="mb-7 text-center">You have not placed any orders in the past 😞</h6>

                        <a class="btn btn-block btn-outline-dark" data-dismiss="modal" href="{{route('shop.product.index')}}">
                            Shop Now!
                        </a>
                    @endif

                    <nav class="d-flex justify-content-center justify-content-md-end mt-10">
                        {{$orders->links()}}
                    </nav>

                </div>
            </div>
        </div>
    </section>

@endsection