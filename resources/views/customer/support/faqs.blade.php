@extends('layouts.customer')

@section('main')
    <nav class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-gray-400" href="/">Home</a></li>
                        <li class="breadcrumb-item active">FAQ</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <section class="pt-7 pb-12">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">

                    <h3 class="mb-10 text-center">Frequently Asked Questions</h3>

                    @foreach($groups as $key => $group)
                        <h5 class="mb-7">{{$group}}:</h5>

                        <ul class="list-group list-group-flush-x mb-9" id="faqCollapseParent-{{$outer_count = $loop->iteration}}">
                            @foreach($faqs[$key] as $faq)
                                <li class="list-group-item">

                                    <a class="dropdown-toggle d-block font-size-lg font-weight-bold text-reset" data-toggle="collapse"
                                       href="#faq-{{$outer_count}}-{{$loop->iteration}}">
                                        {{$faq->question}}
                                    </a>

                                    <div class="collapse" id="faq-{{$outer_count}}-{{$loop->iteration}}" data-parent="#faqCollapseParent-{{$loop->iteration}}">
                                        <div class="mt-5">
                                            <p class="mb-0 font-size-lg text-gray-500">
                                                {!! $faq->answer !!}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
@endsection