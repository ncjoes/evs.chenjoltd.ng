@extends('layouts.customer')

@section('main')

    <!-- BREADCRUMB -->
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item active">My Account - Edit Address</li>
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
                    <h3 class="mb-10">My Account - Add New Address</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-3">
                    @include('_components.account-nav')
                </div>

                <div class="col-12 col-md-9 col-lg-8 offset-lg-1">

                    <!-- Heading -->
                    <h6 class="mb-7">Add New Address</h6>

                    <!-- Form -->
                    <form class="ajax-form" method="post" action="{{route('account.add-address')}}" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="firstName">First Name *</label>
                                    <input class="form-control form-control-sm" id="firstName" name="firstname" type="text" placeholder="First Name" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="lastName">Last Name *</label>
                                    <input class="form-control form-control-sm" id="lastName" name="lastname" type="text" placeholder="Last Name" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="emailAddress">Email Address *</label>
                                    <input class="form-control form-control-sm" id="emailAddress" name="email" type="email" placeholder="Email Address" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="companyName">Company Name</label>
                                    <input class="form-control form-control-sm" id="companyName" name="company" type="text" placeholder="Company Name" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="country">Country *</label>
                                    <select class="form-control form-control-sm" id="country" name="country" required>
                                        <option></option>
                                        @foreach($countries as $country)
                                            <option value="{{$country->id}}">
                                                {{$country->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="region">Region/State *</label>
                                    <select class="form-control form-control-sm" id="region" name="region" required>
                                        <option></option>
                                        @foreach($regions as $region)
                                            <option value="{{$region->id}}">
                                                {{$region->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="street_address">House No./Street Name *</label>
                                    <input class="form-control form-control-sm" id="street_address" name="street_address" type="text" placeholder="House No., Street Name" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="townCity">Town / City *</label>
                                    <input class="form-control form-control-sm" id="townCity" name="city" type="text" placeholder="Town / City" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="zipPostcode">ZIP / Postcode *</label>
                                    <input class="form-control form-control-sm" id="zipPostcode" name="zip_code" type="text" placeholder="ZIP / Postcode" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="mobilePhone">Mobile Phone *</label>
                                    <input class="form-control form-control-sm" id="mobilePhone" name="mobile_number" type="tel" placeholder="Mobile Phone" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox mb-3">
                                        <input type="checkbox" class="custom-control-input" id="defaultBillingAddress" name="default_billing">
                                        <label class="custom-control-label" for="defaultBillingAddress">Default billing address</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-0">
                                        <input type="checkbox" class="custom-control-input" id="defaultShippingAddress" name="default_shipping">
                                        <label class="custom-control-label" for="defaultShippingAddress">Default shipping address</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Button -->
                        <button class="btn btn-dark" type="submit">Add Address</button>

                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection