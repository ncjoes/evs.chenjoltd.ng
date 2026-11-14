@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>Manage Users / Customer Accounts
            <small>(Match: {{$result_count}}; Grand Total: {{$net_count}})</small>
            <a class="btn btn-primary pull-right" href="{{route('admin.account.create')}}">New...</a>
        </h3>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <form action="{{route('admin.account.manage')}}" method="GET" enctype="application/x-www-form-urlencoded">
                <div class="row">
                    <div class="col-sm-12 col-lg-5">
                        <div class="form-group">
                            <label for="search">Search Keyword
                                <small>Search with email, mobile-number, account-UUID, firstname or lastname</small>
                            </label>
                            <input name="search" id="search" class="form-control" value="{{$filter['search']}}">
                        </div>
                    </div>

                    <div class="col-sm-4 col-lg-2">
                        <div class="form-group">
                            <label for="gender" class="small">Gender</label>
                            <select name="gender" id="gender" class="form-control">
                                <option></option>
                                @foreach($genders as $key => $label)
                                    <option value="{{$key}}" @if($filter['gender'] == $key) selected @endif>{{$label}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3 col-lg-2">
                        <div class="form-group">
                            <label for="active" class="small">Recently Active (days)</label>
                            <input name="recently_active" id="active" type="number" min="1" class="form-control" value="{{$filter['recently_active']}}" placeholder="e.g. 30">
                        </div>
                    </div>
                    <div class="col-sm-3 col-lg-2">
                        <div class="form-group">
                            <label for="per_page" class="small">Rows Per Page</label>
                            <input name="per_page" id="per_page" type="number" value="{{$filter['per_page']}}" class="form-control">
                        </div>
                    </div>
                    <div class="col-sm-2 col-lg-1">
                        <a href="{{route('admin.account.manage')}}" class="btn btn-block btn-xs">Reset</a>
                        <button type="submit" class="btn btn-primary btn-block btn-sm"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.account.manage')}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="basic-datatable">
                        <thead>
                        <tr>
                            <th width="4%">SN</th>
                            <th>Account-UUID</th>
                            <th>Full Name</th>
                            <th>Email-Address</th>
                            <th>Mobile Number</th>
                            <th>Gender</th>
                            <th>Date Joined</th>
                            <th>&hellip;</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = startSN($users) @endphp
                        @foreach($users as $_user)
                            <tr>
                                <td>{{$sn++}}</td>
                                <td><label for="i-{{$_user->id}}">{{$_user->uuid}}</label></td>
                                <td><label for="i-{{$_user->id}}">{{$_user->firstname}} {{$_user->lastname}}</label></td>
                                <td><label for="i-{{$_user->id}}">{{$_user->email}}</label></td>
                                <td>{{$_user->mobile_number}}</td>
                                <td>{{$_user->getGenderStr()}}</td>
                                <td>{{date_time_for_humans($_user->created_at)}}</td>
                                <td class="center"><a href="{{$_user->admin_url}}"><i class="fa fa-eye"></i> Details</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center">
                    {{$users->appends($filter)->links()}}
                </div>
            </form>
        </div>
    </div>
@endsection
