@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col-md-6 col-md-offset-2 col-lg-6 col-lg-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Create Category
                    <a href="{{route('admin.category.manage')}}" class="btn btn-sm btn-primary pull-right">All Categories</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{route('admin.category.create')}}">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Category Name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Laptops">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="billing_measure" class="col-md-2 control-label">Billing Measure</label>
                            <div class="col-md-10">
                                <select class="form-control" id="billing_measure" name="billing_measure" required>
                                    @foreach($billing_measures as $key=>$label)
                                        <option value="{{$key}}">{{strtoupper($key)}} ({{$label}})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-primary">Create Category</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
