@extends('layouts.customer')

@section('main')
    <section class="py-12" style="min-height: 50vh;">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6">

                    <!-- Card -->
                    <div class="card card-lg mb-10 mb-md-0">
                        <div class="card-body">

                            <!-- Heading -->
                            <h6 class="mb-7">Returning Customer</h6>

                            <!-- Form -->
                            <form action="{{route('auth.login')}}" class="ajax-form" method="post">
                                @csrf

                                <div class="row">
                                    <div class="col-12">

                                        <!-- Email -->
                                        <div class="form-group">
                                            <label class="sr-only" for="loginEmail">Email Address *</label>
                                            <input class="form-control form-control-sm" id="loginEmail" name="email" type="email" placeholder="Email Address *" required>
                                        </div>

                                    </div>
                                    <div class="col-12">

                                        <!-- Password -->
                                        <div class="form-group">
                                            <label class="sr-only" for="loginPassword">
                                                Password *
                                            </label>
                                            <input class="form-control form-control-sm" id="loginPassword" name="password" type="password" placeholder="Password *" required="">
                                        </div>

                                    </div>
                                    <div class="col-12 col-md">

                                        <!-- Remember -->
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" id="loginRemember" type="checkbox" name="remember">
                                                <label class="custom-control-label" for="loginRemember">
                                                    Remember me
                                                </label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-12 col-md-auto">
                                        <div class="form-group">
                                            <a class="font-size-sm text-reset" data-toggle="modal" href="#modalPasswordReset">Forgot Password?</a>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-sm btn-dark" type="submit">Sign In</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-md-6">
                    <div class="card card-lg">
                        <div class="card-body">

                            <h6 class="mb-7">New Customer</h6>

                            <form class="ajax-form" action="{{route('auth.register')}}" method="post" onsubmit="return false;">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="sr-only" for="firstname">First Name *</label>
                                            <input class="form-control form-control-sm" id="firstname" name="firstname" type="text" placeholder="First Name *" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="sr-only" for="lastname">Last Name *</label>
                                            <input class="form-control form-control-sm" id="lastname" name="lastname" type="text" placeholder="Last Name *" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="sr-only" for="email">Email Address *</label>
                                            <input class="form-control form-control-sm" id="email" name="email" type="email" placeholder="Email Address *" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="sr-only" for="mobile">Mobile Number *</label>
                                            <input class="form-control form-control-sm" id="mobile" name="mobile_number" type="tel" placeholder="Mobile Number *" required>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label class="sr-only" for="password">Password *</label>
                                            <input class="form-control form-control-sm" id="password" name="password" type="password" placeholder="Password *" required>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label class="sr-only" for="password_confirmation">Confirm Password *</label>
                                            <input class="form-control form-control-sm" id="password_confirmation" name="password_confirmation" type="password"
                                                   placeholder="Confirm Password *" required>
                                        </div>

                                    </div>

                                    <div class="col-12 col-md-auto">
                                        <div class="form-group font-size-sm text-muted">
                                            By registering your details, you agree with our Terms &amp; Conditions, and Privacy and Cookie Policy.
                                        </div>
                                    </div>

                                    <!--
                                    <div class="col-12 col-md">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" id="registerNewsletter" type="checkbox">
                                                <label class="custom-control-label" for="registerNewsletter">
                                                    Sign me up for the Newsletter!
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    -->

                                    <div class="col-12">
                                        <button class="btn btn-sm btn-dark" type="submit">Create Account</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection