@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('account.order-history')}}">My Account - Order History</a></li>
                        <li class="breadcrumb-item active">{{$order->uuid}} - Make Payment</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="mb-10">Order Confirmation</h3>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-8 col-lg-6 offset-md-2 offset-lg-3">
                    @if(session()->has('error_message'))
                        <div class="alert alert-warning">
                            <p class="lead">{{session()->get('error_message')}}</p>
                        </div>
                    @endif

                    <div class="card mb-9 bg-light">
                        <div class="card-body">
                            <p>
                                <strong>Billing Address</strong><br/>
                                {!! implode(',<br/>', $order->billing_address) !!}
                            </p>
                            <p>
                                <strong>Shipping Address</strong><br/>
                                {!! implode(',<br/>', $order->shipping_address) !!}
                            </p>
                            <ul class="list-group list-group-sm list-group-flush-y list-group-flush-x">
                                <li class="list-group-item d-flex">
                                    <span>Subtotal</span> <span class="ml-auto font-size-sm">{{$order->getSubTotalStr()}}</span>
                                </li>
                            <!--
                                    <li class="list-group-item d-flex">
                                        <span>Discount</span> <span class="ml-auto font-size-sm">{{$order->getDiscountStr()}}</span>
                                    </li>
                                    -->
                                <li class="list-group-item d-flex">
                                    <span>Tax</span> <span class="ml-auto font-size-sm">{{$order->getTaxesStr()}}</span>
                                </li>
                                <li class="list-group-item d-flex">
                                    <span>Shipping</span> <span class="ml-auto font-size-sm">{{$order->getShippingFeesStr()}}</span>
                                </li>
                                <li class="list-group-item d-flex font-size-lg font-weight-bold">
                                    <span>Total</span> <span class="ml-auto">{{$order->getNetTotalStr()}}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                        <!-- Disclaimer -->
                        <p class="mb-7 font-size-xs text-gray-500">
                            Your personal data will be used to process your order, support
                            your experience throughout this website, and for other purposes
                            described in our privacy policy.
                        </p>

                        @if($paystack_enabled)
                            <form>
                                <script src="https://js.paystack.co/v2/inline.js"></script>
                                <button class="btn btn-block btn-dark" type="button" onClick="payWithPaystack()">Pay with Paystack</button>
                            </form>

                            <script>
                                function payWithPaystack() {
                                    var handler = PaystackPop.setup({
                                        key: '{{$paystack_public_key}}',
                                        ref: '{{$order->uuid}}',
                                        first_name: '{{$order->user->firstname}}',
                                        last_name: '{{$order->user->lastname}}',
                                        email: '{{$order->user->email}}',
                                        phone: '{{$order->user->mobile_number}}',
                                        amount: {{$order->net_total}} * 100,
                                        currency: '{{$defaultCurrency->alpha_code}}',
                                        metadata: {
                                            billing_address: <?= json_encode($order->billing_address); ?>,
                                            shipping_address: <?= json_encode($order->shipping_address); ?>
                                        },
                                        callback: function (response) {
                                            window.location = "{{route('account.verify-payment', ['order' => $order, 'processor' => 'paystack'])}}";
                                        },
                                        onClose: function () {
                                        },
                                    });
                                    handler.openIframe();
                                }
                            </script>
                        @endif

                </div>
            </div>
        </div>
    </section>

    <section class="bg-light py-9">
        @include('_components.features-strip')
    </section>
@endsection