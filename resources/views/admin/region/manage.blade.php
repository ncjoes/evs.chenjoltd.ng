@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>Regions/States of Operation</h3>
    </div>
    <hr/>

    <div class="panel panel-default">
        <div class="panel-heading">
            <form action="{{route('admin.region.manage')}}" method="GET"
                  enctype="application/x-www-form-urlencoded">
                <div class="row">
                    <div class="col-sm-12 col-lg-5">
                        <div class="form-group">
                            <label for="search" class="small">Name</label>
                            <input name="search" id="search" class="form-control" value="{{$filter['search']}}">
                        </div>
                    </div>

                    <div class="col-sm-4 col-lg-2">
                        <div class="form-group">
                            <label for="country" class="small">Country</label>
                            <select name="country" id="country" class="form-control">
                                <option></option>
                                @foreach($countries as $country)
                                    <option value="{{$country->id}}" @if($filter['country']==$country->id) selected @endif>{{$country->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 col-lg-2">
                        <div class="form-group">
                            <label for="status" class="small">Active?</label>
                            <select name="status" id="status" class="form-control">
                                @foreach($statuses as $key=>$label)
                                    <option value="{{$key}}"
                                            @if($filter['status']==$key) selected @endif>{{$label}}
                                    </option>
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
                    <div class="col-sm-2 col-lg-1">
                        <label></label>
                        <button type="submit" class="btn btn-primary form-control btn-block btn-sm">
                            <i class="fa fa-search">Search</i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.region.manage')}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                        <tr>
                            <th width="5em">##</th>
                            <th>Name</th>
                            <th>Capital City</th>
                            <th>Country</th>
                            <th>Is Active?</th>
                            <th width="3em"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($results as $_result)
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td><label for="i-{{$_result->id}}">{{$_result->name}}</label></td>
                                <td>{{$_result->capital}}</td>
                                <th>{{$_result->country->name}}</th>
                                <td>{{$_result->status()}}</td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$_result->id}}" id="i-{{$_result->id}}"></td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="6">
                                <div class="text-right">
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" name="action">
                                        <option value="activate">Activate</option>
                                        <option value="deactivate">De-Activate</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="text-center">
                    {{$results->appends($filter)->links()}}
                </div>
            </form>
        </div>
    </div>
@endsection
