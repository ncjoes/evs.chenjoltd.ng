@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="/">Home</a></li>
                        <li class="breadcrumb-item active">{{$page->title}}</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12" style="min-height: 50vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 font-size-lg text-gray-500">

                    <h3 class="mb-10 text-center text-body">{{$page->title}}</h3>

                    <div>
                        {!! $page->content !!}
                    </div>
                    <div class="row mt-9">
                        <div class="col-12 col-md-6">
                            <a class="btn btn-lg btn-block btn-outline-dark" href="{{route('support.faqs')}}">Have more Questions?</a>
                        </div>
                        <div class="col-12 col-md-6">
                            <a class="btn btn-lg btn-block btn-outline-dark" href="{{route('support.contact')}}">Want to Contact Us?</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection