<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $_pageTitle ?? $org_name }}</title>
    <link rel="shortcut icon" type="image/png" href="{{asset('favicon.png')}}">

    <meta name="description" content="{{$_pageTitle ?? $org_description}}">
    <meta name="author" content="{{$org_name}}">

    <!-- Fonts  -->
    <link href='https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,300' rel='stylesheet' type='text/css'>

    <!-- Base Styling  -->
    <link rel="stylesheet" href="{{asset('css/admin.css')}}"/>
    <link rel="stylesheet" href="{{asset('assets/libs/@fortawesome/fontawesome-free/css/all.min.css')}}"/>
    <style>
        .goog-te-gadget .goog-te-combo {
            margin: 0 !important;
            border: 1px solid #868686;
            background: transparent;

        }

        @media only screen and (max-width: 767px) {
            .goog-te-gadget .goog-te-combo {
                color: black;

            }
        }

        @media screen and (min-width: 1366px) and (max-width: 1920px) {
            body {
                mso-page-scale: 75% !important;
                zoom: 75% !important;
                --moz-zoom: 75% !important;
                --webkit-zoom: 75% !important;
            }
        }
    </style>
    @yield('styles')

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body data-ng-app>

<aside class="left-panel">

    <div class="user text-center my-5">
        <img src="{{asset('images/defaults/user.png')}}" class="img-circle" alt="...">
        <h4 class="user-name">{{$user->name}}</h4>

        <div class="dropdown user-login">
            <button class="btn btn-sm dropdown-toggle btn-rounded px-5" type="button" data-toggle="dropdown"
                    aria-expanded="true">
                <i class="fa fa-sign-out"></i> Sign Out <i class="fa fa-angle-down"></i>
            </button>
            <ul class="dropdown-menu w-auto" role="menu" aria-labelledby="dropdown-menu">
                <li role="presentation"><a role="menuitem" href="{{route('shop.home')}}"><i class="fa fa-line-chart"></i> Homepage</a></li>
                <li role="presentation"><a role="menuitem" class="logout-button" href="#"><i class="fa fa-sign-out"></i> Sign out</a></li>
            </ul>
        </div>
    </div>


    <nav class="navigation">
        <ul class="list-unstyled">
            <li><a href="{{route('admin.dashboard')}}"><i class="fa fa-circle-o-notch"></i><span class="nav-label">Dashboard</span></a></li>
            <li><a href="{{route('admin.order.manage')}}"><i class="fa fa-shopping-cart"></i><span
                        class="nav-label">Manage Orders</span></a></li>
            <li class="has-submenu">
                <a href="#!" class="text-truncate"><i class="fa fa-list-alt"></i><span class="nav-label">Manage Shop / Catalog</span></a>
                <ul class="list-unstyled">
                    <li><a href="{{route('admin.product.manage')}}">Products</a></li>
                    <li><a href="{{route('admin.category.manage')}}">Categories</a></li>
                    <li><a href="#">Product Reviews</a></li>
                    <li><a href="{{route('admin.brand.manage')}}">Brands & Partners</a></li>
                </ul>
            </li>
            <li><a href="{{route('admin.courier.manage')}}"><i class="fa fa-truck-moving"></i><span
                        class="nav-label">Shipping Methods</span></a></li>
            <li>
                <a href="{{route('admin.account.manage')}}" class="text-truncate">
                    <i class="fa fa-users"></i><span class="nav-label">Manage Users / Accounts</span>
                </a>
            </li>
            <li class="has-submenu">
                <a href="#" class="text-truncate"><i class="fa fa-map-marker"></i><span class="nav-label"> Business Locations</span></a>
                <ul class="list-unstyled">
                    <li><a href="{{route('admin.country.manage')}}">Countries</a></li>
                    <li><a href="{{route('admin.region.manage')}}">Regions / States</a></li>
                </ul>
            </li>
            <li><a href="{{route('admin.post.manage')}}"><i class="fa fa-bookmark"></i><span class="nav-label">Blog Posts & Tags</span></a>
            </li>
            <li class="has-submenu">
                <a href="#" class="text-truncate"><i class="fa fa-info-circle"></i><span class="nav-label">Info. Pages & More...</span></a>
                <ul class="list-unstyled">
                    <li><a href="{{route('admin.page.manage')}}">Pages</a></li>
                    <li><a href="{{route('admin.faq.manage')}}">FAQs</a></li>
                    <li><a href="{{route('admin.redirect.manage')}}">URL Redirects</a></li>
                </ul>
            </li>
            <li><a href="{{route('admin.setting.view')}}"><i class="fa fa-cogs"></i><span class="nav-label">Misc. Settings</span></a></li>
        </ul>
    </nav>

</aside>
<!-- Aside Ends-->

<section class="content">
    <header class="top-head container-fluid">
        <button type="button" class="navbar-toggle pull-left">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>

        <nav class="navbar-right float-right text-right" role="navigation">
            <ul class="nav navbar-nav">
                <li>
                    <a href="{{route('admin.dashboard')}}">
                        <i class="fa fa-circle-o-notch"></i> Admin. Dashboard
                    </a>
                </li>
            </ul>
        </nav>
    </header>
    <!-- Header Ends -->

    <div class="wrapper container-fluid">
        @yield('content')
    </div>

    <footer class="container-fluid footer text-center">
        <a href="https://chenjoltd.ng" target="_blank">{{config('app.name')}} &trade; by Chenjo Limited</a>
        <a href="#" class="pull-right scrollToTop"><i class="fa fa-chevron-up"></i></a>
    </footer>
</section>
<!-- Content Block Ends Here (right box)-->

@if(!Auth::guest())
    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none hidden">
        {{ csrf_field() }}
    </form>
@endif

<script src="{{asset('js/admin.js')}}" type="text/javascript"></script>
<script type="text/javascript">
    window.userCurrency = 'NGN';
    window.loginUrl = '{{route('auth.login')}}';
</script>
<script src="{{asset('js/app-config.js')}}" type="text/javascript"></script>

@yield('scripts')
</body>
</html>
