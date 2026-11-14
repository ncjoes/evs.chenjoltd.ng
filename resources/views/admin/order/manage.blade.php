@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Manage Customer Orders
            <small>(Match: {{$result_count}}; Grand Total: {{$net_count}})</small>
        </h1>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <form action="{{route('admin.order.manage')}}" method="GET" enctype="application/x-www-form-urlencoded">
                <div class="row">
                    <div class="col-sm-12 col-lg-6">
                        <div class="form-group">
                            <label for="search">Search Keyword <small>Search with Order-UUID, Billing and Shipping Addresses</small></label>
                            <input name="search" id="search" class="form-control" value="{{$filter['search']}}">
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <div class="form-group">
                            <label for="status" class="small">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option></option>
                                @foreach($statuses as $key => $label)
                                    <option value="{{$key}}" @if($filter['status'] == $key) selected @endif>{{$label}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-3 col-lg-2">
                        <div class="form-group">
                            <label for="per_page" class="small">Rows Per Page</label>
                            <input name="per_page" id="per_page" type="number" value="{{$filter['per_page']}}" class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-3 col-lg-2">
                        <a href="{{route('admin.account.manage')}}" class="btn btn-block btn-xs">Reset</a>
                        <button type="submit" class="btn btn-primary btn-block btn-sm"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.order.manage')}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="basic-datatable">
                        <thead>
                        <tr>
                            <th width="4%">SN</th>
                            <th>Order-Date</th>
                            <th>Order-UUID</th>
                            <th>Customer Name</th>
                            <th>Email-Address</th>
                            <th>Mobile Number</th>
                            <th>Items</th>
                            <th>Net-Total</th>
                            <th>Status</th>
                            <th>&hellip;</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = endSN($orders) @endphp
                        @foreach($orders as $order)
                            <tr>
                                <td>{{$sn--}}</td>
                                <td>{{date_time_for_humans($order->created_at)}}</td>
                                <td><label for="i-{{$order->id}}">{{$order->uuid}}</label></td>
                                <td><label for="i-{{$order->id}}">{{$order->user->firstname}} {{$order->user->lastname}}</label></td>
                                <td>{{$order->user->email}}</td>
                                <td>{{$order->user->mobile_number}}</td>
                                <td>{{$order->products_count}} {{\Illuminate\Support\Str::plural('Product', $order->products_count)}}</td>
                                <td>{{$order->getNetTotalStr()}}</td>
                                <td>{{$order->getStatusStr()}}</td>
                                <td class="center"><a href="{{$order->admin_url}}"><i class="fa fa-eye"></i> Details</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center">
                    {{$orders->appends($filter)->links()}}
                </div>
            </form>
        </div>
    </div>
@endsection
