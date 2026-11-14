@extends('layouts.customer')

@section('main')

    <!-- BREADCRUMB -->
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item active">My Account - Addresses</li>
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
                    <h3 class="mb-10">My Account - Addresses</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-3">
                    @include('_components.account-nav')
                </div>

                <div class="col-12 col-md-9 col-lg-8 offset-lg-1">
                    <div class="row">
                        @foreach($user->addresses as $address)
                            <div class="col-12 col-lg-6">

                                <!-- Card -->
                                <div class="card card-lg bg-light mb-8">
                                    <div class="card-body">

                                        <!-- Heading -->
                                        <h6 class="mb-6">{{$address->getTypeName()}}</h6>

                                        <!-- Text -->
                                        <p class="text-muted mb-0">
                                            {{$address->firstname}} {{$address->lastname}}<br>
                                            {{$address->street_address}} <br>
                                            {{$address->city}}, {{$address->zip_code}} <br>
                                            {{$address->region->name}} <br>
                                            {{$address->country->name}} <br>
                                            {{$address->mobile_number}}
                                        </p>

                                        <!-- Action -->
                                        <div class="card-action card-action-right">
                                            <a class="btn btn-xs btn-circle btn-white-primary" href="{{$address->edit_url}}">
                                                <i class="fe fe-edit-2"></i>
                                            </a>
                                            <button class="btn btn-xs btn-circle btn-white-primary">
                                                <i class="fe fe-x"></i>
                                            </button>

                                        </div>

                                    </div>
                                </div>

                            </div>
                        @endforeach

                        <div class="col-12">
                            <a class="btn btn-block btn-lg btn-outline-border" href="{{route('account.add-address')}}">
                                Add Address <i class="fe fe-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection