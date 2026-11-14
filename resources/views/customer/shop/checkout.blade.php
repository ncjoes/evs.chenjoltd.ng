@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.cart.view')}}">Shopping Cart</a></li>
                        <li class="breadcrumb-item active">Checkout</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Heading -->
                    <h3 class="mb-4">Checkout</h3>
                    @if(Auth::check())
                        <p class="mb-10">
                            You are logged in as {{$user->firstname.' '.$user->lastname}}, <a class="font-weight-bold text-reset logout-button" href="#!">Click here to logout</a>
                        </p>
                    @else
                        <p class="mb-10">
                            Already have an account? <a class="font-weight-bold text-reset" href="{{route('auth.login')}}">Click here to login</a>
                        </p>
                    @endif
                </div>
            </div>
            <form method="post" enctype="multipart/form-data" class="ajax-form" id="checkoutForm" action="{{route('account.place-order')}}">
                <div class="row">
                    <div class="col-12 col-md-7">

                        <h6 class="mb-7">Billing Details</h6>

                        @if(Auth::check() and is_object($billing = $user->getDefaultBillingAddress()))
                            @php
                                $save_address = false
                            @endphp
                            <div class="row mb-9">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingFirstName">First Name *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingFirstName" name="billing[firstname]" type="text"
                                               value="{{$billing->firstname}}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingLastName">Last Name *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingLastName" name="billing[lastname]" type="text"
                                               value="{{$billing->lastname}}" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingEmail">Email *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingEmail" name="billing[email]" type="email" value="{{$billing->email}}"
                                               required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingCompany">Company name</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingCompany" name="billing[company]" type="text" value="{{$billing->company}}"
                                               placeholder="Company name (optional)">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingCountry">Country *</label>
                                        <select class="form-control form-control-sm" id="checkoutBillingCountry" name="billing[country]" required>
                                            <option></option>
                                            @foreach($countries as $country)
                                                <option value="{{$country->id}}" @if($billing->country_id==$country->id) selected @endif>
                                                    {{$country->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingRegion">Region / State *</label>
                                        <select class="form-control form-control-sm" id="checkoutBillingRegion" name="billing[region]" onchange="resetShippingOptions()" required>
                                            <option></option>
                                            @foreach($regions as $region)
                                                <option value="{{$region->id}}" @if($billing->region_id == $region->id) selected @endif>
                                                    {{$region->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingAddress">House No./Street Name *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingAddress" name="billing[street_address]" type="text"
                                               placeholder="House No., Street Name" value="{{$billing->street_address}}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingTown">Town / City *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingTown" name="billing[city]" value="{{$billing->city}}" type="text"
                                               placeholder="Town / City" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingZIP">ZIP / Postcode *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingZIP" name="billing[zip_code]" value="{{$billing->zip_code}}" type="text"
                                               placeholder="ZIP / Postcode" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="checkoutBillingPhone">Mobile Phone *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingPhone" name="billing[mobile_number]" value="{{$billing->mobile_number}}"
                                               type="tel" placeholder="Mobile Phone" required>
                                    </div>
                                </div>

                            </div>
                        @else
                            @php
                                $save_address = true
                            @endphp
                            <div class="row mb-9">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingFirstName">First Name *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingFirstName" name="billing[firstname]" type="text" placeholder="First Name"
                                               required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingLastName">Last Name *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingLastName" name="billing[lastname]" type="text" placeholder="Last Name"
                                               required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingEmail">Email *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingEmail" name="billing[email]" type="email" placeholder="Email" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingCompany">Company name </label>
                                        <input class="form-control form-control-sm" id="checkoutBillingCompany" name="billing[company]" type="text"
                                               placeholder="Company name (optional)">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingCountry">Country *</label>
                                        <select class="form-control form-control-sm" id="checkoutBillingCountry" name="billing[country]" required>
                                            <option></option>
                                            @foreach($countries as $country)
                                                <option value="{{$country->id}}">{{$country->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingRegion">Region / State *</label>
                                        <select class="form-control form-control-sm" id="checkoutBillingRegion" name="billing[region]" onchange="resetShippingOptions()" required>
                                            <option></option>
                                            @foreach($regions as $region)
                                                <option value="{{$region->id}}">{{$region->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="checkoutBillingAddress">House No./Street Name *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingAddress" name="billing[street_address]" type="text"
                                               placeholder="House No., Street Name" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingTown">Town / City *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingTown" name="billing[city]" type="text" placeholder="Town / City" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="checkoutBillingZIP">ZIP / Postcode *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingZIP" name="billing[zip_code]" type="text" placeholder="ZIP / Postcode"
                                               required="">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="checkoutBillingPhone">Mobile Phone *</label>
                                        <input class="form-control form-control-sm" id="checkoutBillingPhone" name="billing[mobile_number]" type="tel" placeholder="Mobile Phone"
                                               required="">
                                    </div>
                                </div>
                            </div>
                        @endif

                        <h6 class="mb-7">Shipping Details</h6>
                        <div class="mb-9">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="checkoutShippingAddress" name="alternate_shipping_address" value="yes" type="checkbox">
                                <label class="custom-control-label font-size-sm" data-toggle="collapse" data-target="#checkoutShippingAddressCollapse"
                                       for="checkoutShippingAddress">
                                    Ship to a different address?
                                </label>
                            </div>

                            <div class="collapse" id="checkoutShippingAddressCollapse">
                                @if(Auth::check() and is_object($shipping = $user->getDefaultShippingAddress()))
                                    <div class="row mt-6">
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingFirstName">First Name *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingFirstName" name="shipping[firstname]" type="text"
                                                       value="{{$shipping->firstname}}">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingLastName">Last Name *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingLastName" name="shipping[lastname]" type="text"
                                                       value="{{$shipping->lastname}}">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingEmail">Email *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingEmail" name="shipping[email]" type="email"
                                                       value="{{$shipping->email}}">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingCompany">Company name</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingCompany" name="shipping[company]" type="text"
                                                       value="{{$shipping->company}}" placeholder="Company name (optional)">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressCountry">Country *</label>
                                                <select class="form-control form-control-sm" id="checkoutShippingAddressCountry" name="shipping[country]">
                                                    <option></option>
                                                    @foreach($countries as $country)
                                                        <option value="{{$country->id}}" @if($shipping->country_id == $country->id) selected @endif>
                                                            {{$country->name}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressRegion">Region / State *</label>
                                                <select class="form-control form-control-sm" id="checkoutShippingAddressRegion" name="shipping[region]"
                                                        onchange="resetShippingOptions()">
                                                    <option></option>
                                                    @foreach($regions as $region)
                                                        <option value="{{$region->id}}" @if($shipping->region_id == $region->id) selected @endif>
                                                            {{$region->name}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutBillingAddress">House No./Street Name *</label>
                                                <input class="form-control form-control-sm" id="checkoutBillingAddress" name="shipping[street_address]"
                                                       value="{{$shipping->street_address}}" type="text" placeholder="House No., Street Name">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressTown">Town / City *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingAddressTown" name="shipping[city]" value="{{$shipping->city}}"
                                                       type="text" placeholder="Town / City">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressZIP">ZIP / Postcode *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingAddressZIP" name="shipping[zip_code]"
                                                       value="{{$shipping->zip_code}}" type="text" placeholder="ZIP / Postcode">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingPhone">Mobile Phone *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingPhone" name="shipping[mobile_number]"
                                                       value="{{$shipping->mobile_number}}" type="tel" placeholder="Mobile Phone">
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row mt-6">
                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingFirstName">First Name *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingFirstName" name="shipping[firstname]" type="text"
                                                       placeholder="First Name">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingLastName">Last Name *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingLastName" name="shipping[lastname]" type="text"
                                                       placeholder="Last Name">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingEmail">Email *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingEmail" name="shipping[email]" type="email" placeholder="Email">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingCompany">Company name </label>
                                                <input class="form-control form-control-sm" id="checkoutShippingCompany" name="shipping[company]" type="text"
                                                       placeholder="Company name (optional)">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressCountry">Country *</label>
                                                <select class="form-control form-control-sm" id="checkoutShippingAddressCountry" name="shipping[country]">
                                                    <option></option>
                                                    @foreach($countries as $country)
                                                        <option value="{{$country->id}}">{{$country->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressRegion">Region / State *</label>
                                                <select class="form-control form-control-sm" id="checkoutShippingAddressRegion" name="shipping[region]"
                                                        onchange="resetShippingOptions()">
                                                    <option></option>
                                                    @foreach($regions as $region)
                                                        <option value="{{$region->id}}">{{$region->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutBillingAddress">House No./Street Name *</label>
                                                <input class="form-control form-control-sm" id="checkoutBillingAddress" name="shipping[street_address]" type="text"
                                                       placeholder="House No., Street Name">
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressTown">Town / City *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingAddressTown" name="shipping[city]" type="text"
                                                       placeholder="Town / City">
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="checkoutShippingAddressZIP">ZIP / Postcode *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingAddressZIP" name="shipping[zip_code]" type="text"
                                                       placeholder="ZIP / Postcode">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="checkoutShippingPhone">Mobile Phone *</label>
                                                <input class="form-control form-control-sm" id="checkoutShippingPhone" name="shipping[mobile_number]" type="tel"
                                                       placeholder="Mobile Phone">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>


                        <!-- Courier options -->
                        <div class="table-responsive mb-6">
                            <table class="table table-bordered table-sm table-hover mb-0">
                                <thead>
                                <tr>
                                    <th class="no-wrap">Shipping Options</th>
                                    <th class="no-wrap">Delivery Time</th>
                                    <th class="text-nowrap">Price</th>
                                </tr>
                                </thead>
                                <tbody id="shippingOptions">
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="3">
                                        <p class="text-center my-0">
                                            <button class="btn btn-light btn-outline-dark" id="fetch-shipping-options-btn" type="button">Get Shipping Options</button>
                                        </p>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="form-group">
                            <label for="checkoutOrderNotes">Order Notes (optional)</label>
                            <textarea class="form-control form-control-sm mb-9 mb-md-0 font-size-xs" id="checkoutOrderNotes" name="order_notes" rows="5"
                                      placeholder="Order Notes (optional)"></textarea>
                        </div>

                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" id="save_addresses_for_later" name="save_addresses_for_later" value="yes" type="checkbox"
                                   @if($save_address) checked @endif>
                            <label class="custom-control-label font-size-sm" for="save_addresses_for_later">
                                Save Billing and Shipping Addresses for Next Time?
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 col-lg-4 offset-lg-1">
                        <h6 class="mb-7">Order Items ({{count($shoppingCart->products)}})</h6>
                        <hr class="my-7">
                        <ul class="list-group list-group-lg list-group-flush-y list-group-flush-x mb-7">
                            @foreach($shoppingCart->getProducts() as $product)
                                <li class="list-group-item">
                                    <div class="row align-items-center">
                                        <input type="hidden" name="products[{{$product->id}}]" value="{{$shoppingCart->products[$product->id]}}">
                                        <div class="col-4">
                                            <a href="{{$product->public_url}}">
                                                <img src="{{$product->photo1_url}}" alt="{{$product->name}}" class="img-fluid">
                                            </a>
                                        </div>
                                        <div class="col">
                                            <p class="mb-4 font-size-sm font-weight-bold">
                                                <a class="text-body" href="{{$product->public_url}}">{{$product->name}}</a> <br>
                                                <span class="text-muted">{{$product->getPrizeStr()}} x {{$shoppingCart->products[$product->id]}}</span>
                                            </p>
                                            <div class="font-size-sm text-muted">
                                                @switch($product->category->billing_measure)
                                                    @case(\App\Models\Core\Route::BM_WEIGHT)
                                                    <small>Weight: {{$product->weight}} KG x {{$shoppingCart->products[$product->id]}}</small>
                                                    @break
                                                    @case(\App\Models\Core\Route::BM_VOLUME)
                                                    <small>Volume: {{$product->volume}} M<sup>3</sup> x {{$shoppingCart->products[$product->id]}}</small>
                                                    @break
                                                @endswitch
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Card -->
                        <div class="card mb-9 bg-light">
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
                                    <li class="list-group-item d-flex">
                                        <span>Shipping</span> <span class="ml-auto font-size-sm" id="cartShippingFees" data-content="cartShipping">--.--</span>
                                    </li>
                                    <li class="list-group-item d-flex font-size-lg font-weight-bold">
                                        <span>Total</span> <span class="ml-auto" id="cartTotal" data-content="cartTotal">{{$shoppingCart->getSubTotalStr()}}</span>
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

                        <!-- Button -->
                        <button class="btn btn-block btn-dark" type="submit">Place Order</button>

                        <!-- Link -->
                        <a class="btn btn-link btn-sm px-0 mt-5 text-body" href="{{route('shop.cart.view')}}">
                            <i class="fe fe-arrow-left mr-2"></i> Back to Cart
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="bg-light py-9">
        @include('_components.features-strip')
    </section>
@endsection

@section('scripts')
    @parent

    <script type="text/javascript">
        window.shippingOptionsURL = '{{route('shop.cart.get-shipping-options')}}';
        window.cartSubTotal = {{$shoppingCart->sub_total}};

        window.resetShippingOptions = function () {
            $('tbody#shippingOptions').html('');
        }

        window.updateShippingFees = function (inputId) {
            var input = $('#' + inputId);
            if (input.is(':checked')) {
                $('#cartShippingFees').html(window.numberFormat.format(input.data('amount')));
                $('[data-content=cartTotal]').html(window.numberFormat.format(input.data('amount') + window.cartSubTotal));
            }
        }

        window.renderShippingOptions = function (data) {
            var tableBody = $('tbody#shippingOptions');
            window.resetShippingOptions();

            data.forEach(function (courier) {
                var rowString =
                    "<tr>" +
                    "<td>" +
                    "<div class='custom-control custom-radio'>" +
                    "<img src='" + courier.photo + "' class='img-fluid' style='max-width: 1.5rem; margin-right: 1rem;'>" +
                    "<input class='custom-control-input' data-amount='" + courier.shipping_fees + "' id='c-" + courier.id + "' name='shipping_option' required " +
                    "type='radio' value='" + courier.id + "' onchange='updateShippingFees(\"c-" + courier.id + "\")'>" +
                    "<label class='custom-control-label text-body text-nowrap' for='c-" + courier.id + "'>" + courier.name + "</label>" +
                    "</div>" +
                    "</td>" +
                    "<td>" + courier.delivery_time.toFixed() + " working days</td>" +
                    "<td>" + window.numberFormat.format(courier.shipping_fees) + "</td>" +
                    "</tr>";
                tableBody.append(rowString);
            });
        }

        $(function () {
            $('#fetch-shipping-options-btn').on('click', function () {
                var btn = $(this);
                var form = $('#checkoutForm');

                btn.attr('disabled', true);

                window.ajaxCall({
                    url: window.shippingOptionsURL,
                    method: form.attr('method').toUpperCase(),
                    data: form.serialize(),
                    onSuccess: function (response) {
                        notify(response);
                        if (typeof response.data !== 'undefined') {
                            window.renderShippingOptions(response.data);
                        }
                    },
                    onFailure: function (xhr) {
                        handleHttpErrors(xhr, form);
                    },
                    onComplete: function (response) {
                        $(btn, form).removeAttr('disabled');
                    }
                });
            });
        });
    </script>
@endsection