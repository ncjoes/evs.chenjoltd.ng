@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>
            Manage Products
            <small>({{$result_count}} / {{$net_count}})</small>
            <a class="btn btn-primary pull-right" href="{{route('admin.product.create')}}">New...</a>
        </h1>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <form action="{{route('admin.product.manage')}}" method="GET"
                  enctype="application/x-www-form-urlencoded">
                <div class="row">
                    <div class="col col-md-4">
                        <div class="form-group">
                            <label for="search" class="small">Product Name</label>
                            <input name="search" id="search" class="form-control" value="{{$filter['search']}}">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="category" class="small">Category</label>
                            <select name="category" id="category" class="form-control form-control-sm chosen-select">
                                <option value="">N/A</option>
                                @foreach($categories as $category)
                                    <option @if($filter['category']==$category->id) selected @endif value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="brand" class="small">Brand</label>
                            <select name="brand" id="brand" class="form-control form-control-sm chosen-select">
                                <option value="">N/A</option>
                                @foreach($brands as $brand)
                                    <option @if($filter['brand']==$brand->id) selected @endif value="{{$brand->id}}">{{$brand->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <div class="form-group">
                            <label for="on_display" class="small">On-Display?</label>
                            <select name="on_display" id="on_display" class="form-control form-control-sm">
                                <option value="">N/A</option>
                                <option @if($filter['on_display']==='1') selected @endif value="1">YES</option>
                                <option @if($filter['on_display']==='0') selected @endif value="0">NO</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-1 d-none d-md-inline-block">
                        <div class="form-group">
                            <label for="per_page" class="small">Rows Per Page</label>
                            <input name="per_page" id="per_page" type="number" value="{{$filter['per_page']}}" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label></label>
                        <button type="submit" class="btn btn-primary form-control btn-block btn-sm">
                            <i class="glyphicon glyphicon-search"> Search</i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.product.manage')}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                        <tr>
                            <th width="3rem">##</th>
                            <th class="text-center">Photo</th>
                            <th>Product Name</th>
                            <th class="text-right">Prize</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>On Display?</th>
                            <th>Created At</th>
                            <th>&hellip;</th>
                            <th width="3%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = startSN($products) @endphp
                        @forelse($products as $product)
                            <tr>
                                <td>{{$sn++}}</td>
                                <td class="text-center"><img src="{{$product->photo1_url}}" class="img-fluid" style="max-height: 2rem"></td>
                                <td><label for="i-{{$product->id}}">{{$product->name}} ({{ $product->manufacture_year }})</label></td>
                                <td class="no-wrap text-right"><strong>{{$product->getPrizeStr()}}</strong></td>
                                <td>{{$product->category->name}}</td>
                                <td>{{$product->brand->name}}</td>
                                <td>{{$product->isOnDisplay()}}</td>
                                <td class="no-wrap">{{date_time_for_humans($product->created_at)}}</td>
                                <td class="center"><a href="{{$product->edit_url}}"><i class="fa fa-edit"></i> Details</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$product->id}}" id="i-{{$product->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center"><strong>Your Catalog is Empty!</strong></td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="10">
                                <div class="pull-right">
                                    <label for="action">With Selected?</label>
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" id="action" name="action">
                                        <option value="delete">Delete</option>
                                        <option value="add-to-display">Show on Display</option>
                                        <option value="remove-from-display">Remove from Display</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="text-center">
                    {{$products->links()}}
                </div>
            </form>
        </div>
    </div>
@endsection
