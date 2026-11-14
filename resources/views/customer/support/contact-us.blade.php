@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="/">Home</a></li>
                        <li class="breadcrumb-item active">Contact Us</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12" style="min-height: 50vh;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3 class="mb-10 text-center">Contact Us</h3>
                </div>
            </div>

            <div class="row justify-content-between">
                <div class="col-12 col-md-5 col-xl-4">
                    <aside class="mb-9 mb-md-0">

                        <h6 class="mb-6">
                            <i class="fe fe-phone text-primary mr-4"></i> Call Us:
                        </h6>

                        <p class="text-gray-500">We're available from 8 am - 6 pm, 7 days a week.</p>
                        <p>
                            <strong>Customer Service:</strong><br>
                            <a class="text-gray-500" href="tel:{{$contactPhone}}">{{$contactPhone}}</a>
                        </p>

                        <hr>
                        <h6 class="mb-6">
                            <i class="fe fe-mail text-primary mr-4"></i> Write to Us:
                        </h6>

                        <p class="text-gray-500">Fill out our form and submit. We will contact you within 24 hours.</p>
                        <p>
                            <strong>Customer Service:</strong><br>
                            <a class="text-gray-500" href="mailto:{{$contactEmail}}">{{$contactEmail}}</a>
                        </p>

                        <hr>
                        <h6 class="mb-6"><i class="fe fe-mail text-primary mr-4"></i> Find Us:</h6>

                        <p class="mb-5 text-gray-500">{{$contactAddress}}</p>

                        <p class="mb-0">
                            <a class="mx-2 text-gray-350" href="{{$facebook_address}}"><i class="fab fa-facebook-f"></i></a>
                            <a class="mx-2 text-gray-350" href="{{$instagram_address}}"><i class="fab fa-instagram"></i></a>
                            <a class="mx-2 text-gray-350" href="{{$twitter_address}}"><i class="fab fa-twitter"></i></a>
                            <a class="mx-2 text-gray-350" href="{{$linkedin_address}}"><i class="fab fa-linkedin-in"></i></a>
                        </p>

                    </aside>
                </div>
                <div class="col-12 col-md-7">

                    <form class="ajax-form" onsubmit="return false;" action="{{route('support.contact')}}" method="post">
                        @csrf

                        <div class="form-group">
                            <label class="sr-only" for="contactName">Your Name *</label>
                            <input class="form-control form-control-sm" id="contactName" name="name" type="text" placeholder="Your Name *" required="">
                        </div>

                        <div class="form-group">
                            <label class="sr-only" for="contactEmail">Your Email *</label>
                            <input class="form-control form-control-sm" id="contactEmail" name="email" type="email" placeholder="Your Email *" required="">
                        </div>

                        <div class="form-group">
                            <label class="sr-only" for="contactTitle">Title *</label>
                            <input class="form-control form-control-sm" id="contactTitle" name="title" type="text" placeholder="Title *" required="">
                        </div>

                        <div class="form-group mb-7">
                            <label class="sr-only" for="contactMessage">Message *</label>
                            <textarea class="form-control form-control-sm" id="contactMessage" name="message" rows="8" placeholder="Message *" required=""></textarea>
                        </div>

                        <button class="btn btn-dark" type="submit">Send Message</button>

                    </form>

                </div>
            </div>
        </div>
    </section>

    @if(strlen($googleMapsLink))
        <div class="map">
            <iframe src="{!! $googleMapsLink !!}" width="100%" height="800" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    @endif
@endsection
