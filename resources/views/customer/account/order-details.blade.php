@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item active">My Account - Order Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12" style="min-height: 50vh;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="mb-10">My Account - Order Details</h3>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-3">
                    @include('_components.account-nav')
                </div>

                <div class="col-12 col-md-9 col-lg-8 offset-lg-1">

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

                            <h6 class="mb-7">Order Items ({{$order->products()->count()}})</h6>
                            <hr class="my-7">
                            <ul class="list-group list-group-lg list-group-flush-y list-group-flush-x mb-7">
                                @foreach($order->products as $product)
                                    <li class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col-3">
                                                <a href="{{$product->public_url}}">
                                                    <img src="{{$product->photo1_url}}" alt="{{$product->name}}" class="img-fluid">
                                                </a>
                                            </div>
                                            <div class="col">
                                                <p class="mb-4 font-size-sm font-weight-bold">
                                                    <a class="text-body" href="{{$product->public_url}}">{{$product->name}}</a> <br>
                                                    <span class="text-muted">{{$product->getPrizeStr()}} x {{$product->pivot->quantity}}</span>
                                                </p>
                                                <div class="font-size-sm text-muted">
                                                    {!! clamp($product->description, 240) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                        </div>
                    </div>

                    <div class="card card-lg mb-5 border">
                        <div class="card-body">
                            <h6 class="mb-7">Order Total</h6>
                            <ul class="list-group list-group-sm list-group-flush-y list-group-flush-x mb-5">
                                <li class="list-group-item d-flex">
                                    <span>Subtotal</span>
                                    <span class="ml-auto">{{$order->getSubTotalStr()}}</span>
                                </li>
                                <li class="list-group-item d-flex">
                                    <span>Tax</span>
                                    <span class="ml-auto">{{$order->getTaxesStr()}}</span>
                                </li>
                                <li class="list-group-item d-flex">
                                    <span>Shipping</span>
                                    <span class="ml-auto">{{$order->getShippingFeesStr()}}</span>
                                </li>
                                <li class="list-group-item d-flex font-size-lg font-weight-bold">
                                    <span>Total</span>
                                    <span class="ml-auto">{{$order->getNetTotalStr()}}</span>
                                </li>
                            </ul>

                            @if($order->status == \App\Models\Core\Order::S_UNPAID)
                                <a class="btn btn-block btn-dark" href="{{route('account.make-payment',['order'=>$order])}}">Proceed to Make Payment</a>
                            @endif
                        </div>
                    </div>

                    <div class="card card-lg border">
                        <div class="card-body">
                            <h6 class="mb-7">Billing &amp; Shipping Details</h6>
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <p class="mb-4 font-weight-bold">Billing Address:</p>

                                    <p class="mb-7 mb-md-0 text-gray-500">
                                        {!! implode(',<br/>', $order->billing_address) !!}
                                    </p>

                                </div>
                                <div class="col-12 col-md-4">
                                    <p class="mb-4 font-weight-bold">Shipping Address:</p>

                                    <p class="mb-7 mb-md-0 text-gray-500">
                                        {!! implode(',<br/>', $order->shipping_address) !!}
                                    </p>

                                </div>
                                <div class="col-12 col-md-4">
                                    <p class="mb-4 font-weight-bold">Shipping Method:</p>
                                    <p class="mb-7 text-gray-500">
                                        {{$order->courier->name}} <br>
                                        ({{round($order->shipping_details['time'])}} working days)
                                    </p>

                                    @if(is_array($payment_detail = $order->payment_details) and sizeof($payment_detail))
                                        <p class="mb-4 font-weight-bold">
                                            Payment Method:
                                        </p>
                                        <p class="mb-0 text-gray-500">
                                            {!! implode(',<br/>', $order->getPaymentMethod()) !!}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

@endsection