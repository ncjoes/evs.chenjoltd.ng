<!doctype html>
<html lang="en">
<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    @if(strlen((string)$g_analytics_id))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{$g_analytics_id}}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());
            gtag('config', '{{$g_analytics_id}}');
        </script>
    @endif

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicons -->
    <link rel="shortcut icon" type="image/png" href="{{asset('favicon.png')}}">

    <!-- Libs CSS -->
    <link rel="stylesheet" href="{{asset('assets/libs/@fancyapps/fancybox/dist/jquery.fancybox.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/libs/@fortawesome/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/libs/flickity/dist/flickity.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/libs/highlightjs/styles/vs2015.css')}}">
    <link rel="stylesheet" href="{{asset('assets/libs/simplebar/dist/simplebar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/libs/flickity-fade/flickity-fade.css')}}">
    <link rel="stylesheet" href="{{asset('assets/fonts/feather/feather.css')}}">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/theme.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/theme-customizations.css')}}">

    <link rel="stylesheet" href="{{asset('css/toastr.min.css')}}">

    <style type="text/css">
        .float {
            position: fixed;
            width: auto;
            padding: 0.5rem 1rem;
            font-weight: bold;
            bottom: 1rem;
            right: 1rem;
            background-color: green;
            color: #FFF;
            border-radius: 10%;
            text-align: center;
            box-shadow: 2px 2px 3px #000;
        }

        .float:hover {
            color: white;
        }

        .my-float {
            margin-top: 22px;
        }
    </style>

    @yield('styles')

    <title>{{$org_name}}</title>
</head>
<body>

@include('_components.modals.shopping-cart')

<div class="navbar navbar-topbar navbar-expand-xl navbar-light bg-light">
    <div class="container">

        <div class="mr-xl-8">
            <i class="fe fe-truck mr-2"></i> <span class="heading-xxxs">Shipping Available Nationwide</span>
        </div>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#topbarCollapse" aria-controls="topbarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="topbarCollapse">
            <ul class="nav nav-divided navbar-nav mr-auto">
            </ul>

            <ul class="nav navbar-nav mr-8">
                <li class="nav-item"><a class="nav-link" href="{{route('support.faqs')}}">FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Shipping Options</a></li>
                <li class="nav-item"><a class="nav-link" href="{{route('support.contact')}}">Contact</a></li>
            </ul>

            <ul class="nav navbar-nav flex-row">
                @if(strlen($facebook_address))
                <li class="nav-item"><a class="nav-link text-gray-350" href="{{$facebook_address}}"><i class="fab fa-facebook-f"></i></a></li>
                @endif
                @if(strlen($twitter_address))
                <li class="nav-item ml-xl-n4"><a class="nav-link text-gray-350" href="{{$twitter_address}}"><i class="fab fa-twitter"></i></a></li>
                @endif
                @if(strlen($instagram_address))
                <li class="nav-item ml-xl-n4"><a class="nav-link text-gray-350" href="{{$instagram_address}}"><i class="fab fa-instagram"></i></a></li>
                @endif
                @if(strlen($linkedin_address))
                <li class="nav-item ml-xl-n4"><a class="nav-link text-gray-350" href="{{$linkedin_address}}"><i class="fab fa-linkedin-in"></i></a></li>
                @endif
            </ul>

        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">

        <a class="navbar-brand" href="{{route('shop.home')}}">
            @if(empty($headerLogoSetting->value))
                {{$org_name}}
            @else
                <img alt="{{$org_name}}" src="{{$headerLogoSetting->getImageUrl('value')}}" class="img-fluid" style="max-height: 72px; margin:-16px 0;">
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{route('shop.home')}}"><i class="fa fa-home"></i> Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="{{route('shop.product.index')}}">Shop</a>
                    <div class="dropdown-menu">
                        <div class="card card-lg">
                            <div class="card-body">
                                <ul class="list-styled font-size-sm">
                                    @foreach($categories as $category)
                                        <li class="list-styled-item">
                                            <a class="list-styled-link" href="{{$category->public_url}}">{{$category->name}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                @if(is_object($primePage))
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="{{$primePage->url}}">{{$primePage->title}}</a>
                        <div class="dropdown-menu">
                            <div class="card card-lg">
                                <div class="card-body">
                                    <ul class="list-styled font-size-sm">
                                        @foreach($pages as $page)
                                            @if($page->show_in_menu)
                                                <li class="list-styled-item"><a class="list-styled-link" href="{{$page->url}}">{{$page->title}}</a></li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                @endif

                <li class="nav-item"><a class="nav-link" href="{{route('blog.post.index')}}">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="tel:{{$contactPhone}}"><i class="fa fa-phone-square"></i> Call</a></li>
                <li class="nav-item"><a class="nav-link" href="mailto:{{$contactEmail}}"><i class="fa fa-envelope-square"></i> Email</a></li>
            </ul>

            <ul class="navbar-nav flex-row">
                @if(Auth::check())
                    <li class="nav-item ml-lg-n4"><a class="nav-link" href="{{route('account.order-history')}}">Account <i class="fe fe-user"></i></a></li>
                    <li class="nav-item ml-lg-n4"><a class="nav-link" href="{{route('account.wishlist')}}"><i class="fe fe-heart"></i></a></li>
                @else
                    <li class="nav-item ml-lg-n4"><a class="nav-link" href="{{route('auth.login')}}"><i class="fe fe-log-in"></i></a></li>
                @endif
                <li class="nav-item ml-lg-n4">
                    <a class="nav-link" data-toggle="modal" href="#modalShoppingCart">
                    <!-- @if(count($shoppingCart->products)) View Cart @endif &nbsp; -->
                        <span data-cart-items="{{count($shoppingCart->products)}}"><i class="fe fe-shopping-cart"></i></span>
                    </a>
                </li>
            </ul>

        </div>

    </div>
</nav>

@yield('main')

<footer class="bg-dark bg-cover @@classList" style="background-image: url(/assets/img/patterns/pattern-2.svg)">
    <div class="py-12 border-bottom border-gray-700">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-6">

                    <h5 class="mb-7 text-center text-white">Want to Stay Ahead of the Trends?</h5>

                    <form class="mb-11" onsubmit="return false;">
                        <div class="form-row align-items-start">
                            <div class="col">
                                <input type="email" class="form-control form-control-gray-700 form-control-lg" required placeholder="Enter Email *">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-gray-500 btn-lg">Subscribe</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-3 text-center">

                    <h4 class="mb-6 text-white">
                        @if(empty($footerLogoSetting->value))
                            {{$org_name}}
                        @else
                            <img alt="{{$org_name}}" src="{{$footerLogoSetting->getImageUrl('value')}}" class="img-fluid">
                        @endif
                    </h4>

                    <ul class="list-unstyled list-inline mb-7 mb-md-0">
                        @if(strlen($facebook_address))
                        <li class="list-inline-item"><a href="{{$facebook_address}}" class="text-gray-350"><i class="fab fa-facebook-f"></i></a></li>
                        @endif
                        @if(strlen($twitter_address))
                        <li class="list-inline-item"><a href="{{$twitter_address}}" class="text-gray-350"><i class="fab fa-twitter"></i></a></li>
                        @endif
                        @if(strlen($instagram_address))
                        <li class="list-inline-item"><a href="{{$instagram_address}}" class="text-gray-350"><i class="fab fa-instagram"></i></a></li>
                        @endif
                        @if(strlen($linkedin_address))
                        <li class="list-inline-item"><a href="{{$linkedin_address}}" class="text-gray-350"><i class="fab fa-linkedin-in"></i></a></li>
                        @endif
                    </ul>

                </div>

                <div class="col-6 col-sm">
                    <h6 class="heading-xxs mb-4 text-white">Support</h6>

                    <ul class="list-unstyled mb-7 mb-sm-0">
                        <li><a class="text-gray-300" href="{{route('support.faqs')}}">FAQs</a></li>
                        <!--<li><a class="text-gray-300" href="#">Discounts</a></li>-->
                        <li><a class="text-gray-300" href="#">Shipping Options</a></li>
                        <li><a class="text-gray-300" href="{{route('support.contact')}}">Contact Us</a></li>
                    </ul>

                </div>

                <div class="col-6 col-sm">
                    <h6 class="heading-xxs mb-4 text-white"><a href="{{route('shop.product.index')}}">Shop</a></h6>

                    <ul class="list-unstyled mb-7 mb-sm-0">
                        @foreach($categories as $category)
                            <li><a class="text-gray-300" href="{{$category->public_url}}">{{$category->name}}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-6 col-sm">
                    <h6 class="heading-xxs mb-4 text-white">Company</h6>

                    <ul class="list-unstyled mb-0">
                        @foreach($pages as $page)
                            @if($page->show_in_footer)
                                <li><a class="text-gray-300" href="{{$page->url}}">{{$page->title}}</a></li>
                            @endif
                        @endforeach
                    </ul>

                </div>

                <div class="col-6 col-sm">
                    <h6 class="heading-xxs mb-4 text-white"><a href="{{route('support.contact')}}">Contact</a></h6>

                    <ul class="list-unstyled mb-0">
                        <li><a class="text-gray-300" href="tel:{{$contactPhone}}">{{$contactPhone}}</a></li>
                        <li><a class="text-gray-300" href="mailto:{{$contactEmail}}">{{$contactEmail}}</a></li>
                        <li><a class="text-gray-300" href="#!">{{$contactAddress}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="py-6">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p class="mb-3 mb-md-0 font-size-xxs text-muted">
                        © {{date('Y')}} All rights reserved. Powered by <a href="https://chenjoltd.ng" target="_blank">Chenjo Limited</a>.
                    </p>
                </div>
                <div class="col-auto">
                    <img class="footer-payment" src="{{asset('images/paystack_payment_logo.png')}}" alt="...">
                </div>
            </div>

        </div>
    </div>

    @if(strlen($whatsapp_number))
        <a href="https://wa.me/c/{{$whatsapp_number}}" target="_blank" class="float">
            Chat <span class="my-float"><i class="fab fa-whatsapp"></i></span>
        </a>
    @endif
</footer>

@if(Auth::check())
    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none hidden">
        {{ csrf_field() }}
    </form>
@endif

<!-- JAVASCRIPT -->
<!-- Libs JS -->
<script src="{{asset('assets/libs/jquery/dist/jquery.min.js')}}"></script>
<script src="{{asset('assets/libs/@fancyapps/fancybox/dist/jquery.fancybox.min.js')}}"></script>
<script src="{{asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/libs/flickity/dist/flickity.pkgd.min.js')}}"></script>
<script src="{{asset('assets/libs/highlightjs/highlight.pack.min.js')}}"></script>
<script src="{{asset('assets/libs/jarallax/dist/jarallax.min.js')}}"></script>
<script src="{{asset('assets/libs/list.js/dist/list.min.js')}}"></script>
<script src="{{asset('assets/libs/simplebar/dist/simplebar.min.js')}}"></script>
<script src="{{asset('assets/libs/smooth-scroll/dist/smooth-scroll.min.js')}}"></script>
<script src="{{asset('assets/libs/flickity-fade/flickity-fade.js')}}"></script>

<!-- Map (replace the API key to enable) -->
<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCnKt8_N4-FKOnhI_pSaDL7g_g-XI1-R9E"></script>-->

<!-- Theme JS -->
<script src="{{asset('assets/js/theme.min.js')}}"></script>

<script src="{{asset('js/toastr.min.js')}}"></script>
<script src="{{asset('js/app-config.js')}}"></script>
<script src="{{asset('js/utils.js')}}"></script>
<script>
    window.userCurrency = 'NGN';
    window.endpoints = {
        addToCart: '{{route('shop.cart.add-item')}}',
        removeFromCart: '{{route('shop.cart.remove-item')}}'
    }
</script>

@if($livechat_service)
    @include('_components.Livechat.'.$livechat_service)
@endif

@yield('scripts')

</body>
</html>
