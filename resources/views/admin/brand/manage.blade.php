@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>
            Manage Brands & Partners
            <a class="btn btn-primary pull-right" href="{{route('admin.brand.create')}}">New...</a>
        </h3>
    </div>
    <hr/>

    <div class="panel panel-default">
        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.brand.manage')}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                        <tr>
                            <th width="3rem">##</th>
                            <th width="5rem">Photo</th>
                            <th>Brand/Partner Name</th>
                            <th>No. of Products</th>
                            <th>Website</th>
                            <th>&hellip;</th>
                            <th width="3%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = startSN($brands) @endphp
                        @forelse($brands as $brand)
                            <tr>
                                <td>{{$sn++}}</td>
                                <td><img src="{{$brand->photo_url}}" alt="..." style="max-height: 2rem;"></td>
                                <td><label for="i-{{$brand->id}}">{{$brand->name}}</label></td>
                                <td class="no-wrap">{{$brand->products()->count()}} products</td>
                                <td class="no-wrap">{{$brand->website}}</td>
                                <td class="center"><a href="{{$brand->edit_url}}"><i class="fa fa-edit"></i> Details</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$brand->id}}" id="i-{{$brand->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center"><strong>No brands/partners has been created yet!</strong></td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5">{{$brands->links()}}</td>
                            <td colspan="2">
                                <div class="pull-right">
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" name="action">
                                        <option value="delete">Delete</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </form>
        </div>
    </div>
@endsection
