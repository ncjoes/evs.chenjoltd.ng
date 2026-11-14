@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item active">Shopping Cart</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12" style="min-height: 40vh;">
        <div class="container">

            @if(count($shoppingCart->products))
                <div class="row">
                    <div class="col-12">

                        <!-- Heading -->
                        <h3 class="mb-10 text-center">Shopping Cart</h3>
                        <p class="lead text-center alert alert-info">Kindly contact us for current pricing information.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-7">

                        <form class="ajax-form" method="post" action="{{route('shop.cart.update-items')}}">
                            <!-- List group -->
                            <ul class="list-group list-group-lg list-group-flush-x mb-6">
                                @foreach($shoppingCart->getProducts() as $product)
                                    <li class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col-3">
                                                <a href="{{$product->public_url}}">
                                                    <img class="img-fluid" src="{{$product->photo1_url}}" alt="{{$product->name}}">
                                                </a>
                                            </div>
                                            <div class="col">
                                                <div class="d-flex mb-2 font-weight-bold">
                                                    <a class="text-body" href="{{$product->public_url}}">{{$product->name}}</a>
                                                    <span class="ml-auto">{{$product->getPrizeStr()}}</span>
                                                </div>

                                                <!-- Text -->
                                                <p class="mb-7 font-size-sm text-muted">
                                                    {{$product->description}}
                                                </p>

                                                <!--Footer -->
                                                <div class="d-flex align-items-center">
                                                    <input class="form-control form-control-xxs w-25" type="number" name="products[{{$product->id}}]"
                                                           value="{{$shoppingCart->products[$product->id]}}">

                                                    <!-- Remove -->
                                                    <a class="font-size-xs text-gray-400 ml-auto" href="#!" data-action="remove-from-cart" data-id="{{$product->id}}">
                                                        <i class="fe fe-x"></i> Remove
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Footer -->
                            <div class="row align-items-end justify-content-between mb-10 mb-md-0">
                                <div class="col-12 col-md-7">
                                    <div class="mb-7 mb-md-0">
                                        <!--
                                        <label class="font-size-sm font-weight-bold" for="cartCouponCode">Coupon code:</label>
                                        <div class="row form-row">
                                            <div class="col">
                                                <input class="form-control form-control-sm" id="cartCouponCode" type="text" placeholder="Enter coupon code*">
                                            </div>
                                            <div class="col-auto">
                                                <button class="btn btn-sm btn-dark" type="submit">Apply</button>
                                            </div>
                                        </div>
                                        -->
                                    </div>
                                </div>
                                <div class="col-12 col-md-auto">
                                    <button type="submit" class="btn btn-sm btn-outline-dark">Update Cart</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-12 col-md-5 col-lg-4 offset-lg-1">

                        <!-- Total -->
                        <div class="card mb-7 bg-light">
                            <div class="card-body">
                                <ul class="list-group list-group-sm list-group-flush-y list-group-flush-x">
                                    <li class="list-group-item d-flex">
                                        <span>Subtotal</span> <span class="ml-auto font-size-sm">{{$shoppingCart->getSubTotalStr()}}</span>
                                    </li>
                                    <!--
                                    <li class="list-group-item d-flex">
                                        <span>Tax</span> <span class="ml-auto font-size-sm">$00.00</span>
                                    </li>
                                    -->
                                    <li class="list-group-item d-flex font-size-lg font-weight-bold">
                                        <span>Total</span> <span class="ml-auto font-size-sm">{{$shoppingCart->getSubTotalStr()}}</span>
                                    </li>
                                    <li class="list-group-item font-size-sm text-center text-gray-500">
                                        Shipping cost calculated at Checkout *
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Button -->
                        <a class="btn btn-block btn-dark mb-2" href="{{route('shop.cart.checkout')}}">Proceed to Checkout</a>

                        <!-- Link -->
                        <a class="btn btn-link btn-sm px-0 text-body" href="{{route('shop.product.index')}}">
                            <i class="fe fe-arrow-left mr-2"></i> Continue Shopping
                        </a>

                    </div>
                </div>
            @else
                <div class="text-center">
                    <h6 class="mb-7">Your cart is empty 😞</h6>

                    <a class="btn btn-outline-dark" data-dismiss="modal" href="{{route('shop.product.index')}}">
                        Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section class="bg-light py-9">
        @include('_components.features-strip')
    </section>
@endsection