@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>
            Manage Couriers / Shipping Methods
            <a class="btn btn-primary pull-right" href="{{route('admin.courier.create')}}">New...</a>
        </h3>
    </div>
    <hr/>

    <div class="panel panel-default">
        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.courier.manage')}}">
                {{csrf_field()}}

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                        <tr>
                            <th width="3rem">##</th>
                            <th width="5rem">Photo</th>
                            <th>Courier Name</th>
                            <th>Routes</th>
                            <th>Website</th>
                            <th>Tracking URL</th>
                            <th>Is Active?</th>
                            <th>&hellip;</th>
                            <th width="3%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = startSN($couriers) @endphp
                        @forelse($couriers as $courier)
                            <tr>
                                <td>{{$sn++}}</td>
                                <td class="text-center"><img src="{{$courier->photo_url}}" alt="..." style="max-height: 2rem;"></td>
                                <td><label for="i-{{$courier->id}}">{{$courier->name}}</label></td>
                                <td class="no-wrap">{{$routes_count = $courier->routes()->count()}} {{\Illuminate\Support\Str::plural('Route', $routes_count)}}</td>
                                <td class="no-wrap">{{$courier->website}}</td>
                                <td class="no-wrap">{{$courier->tracking_url}}</td>
                                <td class="no-wrap">{{$courier->status()}}</td>
                                <td class="center"><a href="{{$courier->edit_url}}"><i class="fa fa-edit"></i> Edit</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$courier->id}}" id="i-{{$courier->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center"><strong>No couriers has been defined yet!</strong></td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="9">
                                <div class="pull-right">
                                    <label for="action">With Selected?</label>
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" id="action" name="action">
                                        <option value="delete">Delete</option>
                                        <option value="activate">Activate</option>
                                        <option value="de-activate">De-activate</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="text-center my-5">{{$couriers->links()}}</div>

            </form>
        </div>
    </div>
@endsection
