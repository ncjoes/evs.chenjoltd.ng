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
                        <li class="breadcrumb-item active">
                            My Account - Personal Info.
                        </li>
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
                    <h3 class="mb-10">My Account - Personal Info.</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-3">
                    @include('_components.account-nav')
                </div>
                <div class="col-12 col-md-9 col-lg-8 offset-lg-1">

                    <!-- Form -->
                    <form method="post" enctype="multipart/form-data" action="{{route('account.update-profile')}}" class="ajax-form">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="firstname">First Name *</label>
                                    <input class="form-control form-control-sm" id="firstname" name="firstname" type="text" placeholder="First Name *" value="{{$user->firstname}}"
                                           required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="lastname">Last Name *</label>
                                    <input class="form-control form-control-sm" id="lastname" name="lastname" type="text" placeholder="Last Name *" value="{{$user->lastname}}"
                                           required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="mobile">Mobile Number *</label>
                                    <input class="form-control form-control-sm" id="mobile" name="mobile_number" type="tel" placeholder="Mobile Number *"
                                           value="{{$user->mobile_number}}" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input class="form-control form-control-sm" id="email" name="email" type="email" placeholder="Email Address *" value="{{$user->email}}"
                                           required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label for="date_of_birth">Date of Birth</label>
                                    <input class="form-control form-control-sm" id="date_of_birth" value="{{$user->date_of_birth}}" name="date_of_birth" type="date">
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group mb-8">
                                    <label>Gender</label>
                                    <div class="btn-group-toggle" data-toggle="buttons">
                                        @foreach($genders as $key=>$label)
                                            <label class="btn btn-sm btn-outline-border @if($key==$user->gender) active @endif">
                                                <input type="radio" name="gender" value="{{$key}}" @if($key==$user->gender) checked @endif> {{$label}}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-dark" type="submit">Save Changes</button>
                            </div>
                        </div>
                    </form>


                    <form class="mt-12">
                        <h3 class="mb-5">Change Password</h3>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="accountPassword">Current Password *</label>
                                    <input class="form-control form-control-sm" id="accountPassword" type="password" placeholder="Current Password *" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="AccountNewPassword">New Password *</label>
                                    <input class="form-control form-control-sm" id="AccountNewPassword" type="password" placeholder="New Password *" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="AccountNewPassword">Confirm New Password *</label>
                                    <input class="form-control form-control-sm" id="AccountNewPassword" type="password" placeholder="New Password *" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-dark" type="submit">Change Password</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

@endsection