@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3><strong>Shopper. Admin Panel<sup>&trade;</sup></strong></h3>
    </div>
    <hr/>

    <div class="panel panel-default mb-5">
        <div class="panel-heading clearfix">
            <strong>Customer Orders</strong>
            <a href="{{route('admin.order.manage')}}" class="btn btn-sm btn-primary pull-right"><i class="fa fa-list"></i> Manage Orders</a>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-bank fa-3x small"></i>
                            <p class="h4">Awaiting Payment</p>
                            <a href="{{route('admin.order.manage',['status'=>\App\Models\Core\Order::S_UNPAID])}}">
                                <h2 class="h2">
                                    <span class="small">{{$stats['order']['unpaid_count']}} {{\Illuminate\Support\Str::plural('Order',$stats['order']['unpaid_count'])}}</span><br/>
                                    <span class="money">{{$stats['order']['unpaid_amount']}}</span>
                                </h2>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-truck-loading fa-3x small"></i>
                            <p class="h4">Payment Received. Awaiting Shipping</p>
                            <a href="{{route('admin.order.manage',['status'=>\App\Models\Core\Order::S_PAYMENT_OK])}}">
                                <h2 class="h2">
                                    <span class="small">{{$stats['order']['paid_count']}} {{\Illuminate\Support\Str::plural('Order',$stats['order']['paid_count'])}}</span><br/>
                                    <span class="money">{{$stats['order']['paid_amount']}}</span>
                                </h2>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-truck fa-3x small"></i>
                            <p class="h4">Shipped. On Transit.</p>
                            <a href="{{route('admin.order.manage',['status'=>\App\Models\Core\Order::S_SHIPPED_OUT])}}">
                                <h2 class="h2">
                                    <span class="small">{{$stats['order']['shipped_count']}} {{\Illuminate\Support\Str::plural('Order',$stats['order']['shipped_count'])}}</span><br/>
                                    <span class="money">{{$stats['order']['shipped_amount']}}</span>
                                </h2>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-person-booth fa-3x small"></i>
                            <p class="h4">Delivered</p>
                            <a href="{{route('admin.order.manage',['status'=>\App\Models\Core\Order::S_DELIVERED])}}">
                                <h2 class="h2">
                                    <span class="small">{{$stats['order']['delivered_count']}} {{\Illuminate\Support\Str::plural('Order',$stats['order']['delivered_count'])}}</span><br/>
                                    <span class="money">{{$stats['order']['delivered_amount']}}</span>
                                </h2>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-default mt-5 mb-5">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-shopping-cart fa-3x small"></i>
                            <p class="h4">Products</p>
                            <div class="h2 row">
                                <a href="{{route('admin.product.manage')}}" class="col-xs-6">
                                    <span class="money">{{$stats['product']['net_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Total Entry', $stats['product']['net_count'])}}</span>
                                </a>
                                <a href="{{route('admin.product.manage',['on_display'=>1])}}" class="col-xs-6">
                                    <span class="money">{{$stats['product']['on_display_count']}}</span>
                                    <span class="small">On Display</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-users fa-3x small"></i>
                            <p class="h4">User Accounts</p>
                            <div class="h2 row">
                                <a href="{{route('admin.account.manage')}}" class="col-xs-6">
                                    <span class="money">{{$stats['user']['net_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Total Account', $stats['user']['net_count'])}}</span>
                                </a>
                                <a href="{{route('admin.account.manage',['recently_active'=>30])}}" class="col-xs-6">
                                    <span class="money">{{$stats['user']['active_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Active Account', $stats['user']['active_count'])}}</span>
                                    <span class="small"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-map-marked fa-3x small"></i>
                            <p class="h4">Locations</p>
                            <div class="h2 row">
                                <a href="{{route('admin.country.manage')}}" class="col-xs-6">
                                    <span class="money">{{$stats['location']['country_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Country', $stats['location']['country_count'])}}</span>
                                </a>
                                <a href="{{route('admin.region.manage')}}" class="col-xs-6">
                                    <span class="money">{{$stats['location']['region_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Region', $stats['location']['region_count'])}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-default mt-5 mb-5">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-comments fa-2x small"></i>
                            <p class="h5">Product Reviews</p>
                            <div class="h4 row">
                                <a href="#" class="col-xs-6">
                                    <span class="money">{{$stats['review']['net_count']}}</span><br/>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Total Entry', $stats['review']['net_count'])}}</span>
                                </a>
                                <a href="#" class="col-xs-6">
                                    <span class="money">{{$stats['review']['published_count']}}</span><br/>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Published Entry', $stats['review']['published_count'])}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-layer-group fa-2x small"></i>
                            <p class="h5">Product Categories</p>
                            <div class="h4 row">
                                <a href="{{route('admin.category.manage')}}">
                                    <span class="money">{{$stats['category']['net_count']}}</span><br/>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Category', $stats['category']['net_count'])}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-font fa-2x small"></i>
                            <p class="h5">Brands / Partners</p>
                            <div class="h4 row">
                                <a href="{{route('admin.brand.manage')}}">
                                    <span class="money">{{$stats['brand']['net_count']}}</span><br/>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Brand', $stats['brand']['net_count'])}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center">
                            <i class="fa fa-truck-moving fa-2x small"></i>
                            <p class="h5">Couriers / Shipping Methods</p>
                            <div class="h4 row">
                                <a href="{{route('admin.courier.manage')}}" class="col-xs-6">
                                    <span class="money">{{$stats['courier']['net_count']}}</span><br/>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Total Courier', $stats['courier']['net_count'])}}</span>
                                </a>
                                <a href="{{route('admin.courier.manage')}}" class="col-xs-6">
                                    <span class="money">{{$stats['courier']['active_count']}}</span><br/>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Active Courier', $stats['courier']['active_count'])}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="panel panel-default mt-5 mb-5">
        <div class="panel-body">
            <div class="row">

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center  row">
                            <p class="col-xs-6"><i class="fa fa-clipboard-list fa-2x small"></i> <span class="h5">Blog Posts</span></p>
                            <p class="col-xs-6 h4">
                                <a href="{{route('admin.post.manage')}}">
                                    <span class="money">{{$stats['blog_post_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Post', $stats['blog_post_count'])}}</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center  row">
                            <p class="col-xs-6"><i class="fa fa-question-circle fa-2x small"></i> <span class="h5">FAQs</span></p>
                            <p class="col-xs-6 h4">
                                <a href="{{route('admin.faq.manage')}}">
                                    <span class="money">{{$stats['support_faq_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('FAQ', $stats['support_faq_count'])}}</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center  row">
                            <p class="col-xs-6"><i class="fa fa-info-circle fa-2x small"></i> <span class="h5">Info. Pages</span></p>
                            <p class="col-xs-6 h4">
                                <a href="{{route('admin.page.manage')}}">
                                    <span class="money">{{$stats['support_page_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Page', $stats['support_page_count'])}}</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-info">
                        <div class="panel-body text-center  row">
                            <p class="col-xs-6"><i class="fa fa-link fa-2x small"></i> <span class="h5">URL/Link Redirects</span></p>
                            <p class="col-xs-6 h4">
                                <a href="{{route('admin.redirect.manage')}}">
                                    <span class="money">{{$stats['url_redirect_count']}}</span>
                                    <span class="small">{{\Illuminate\Support\Str::plural('Link', $stats['url_redirect_count'])}}</span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
