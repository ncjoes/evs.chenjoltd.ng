@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col-md-6 col-md-offset-2 col-lg-6 col-lg-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Create Brand/Partners
                    <a href="{{route('admin.brand.manage')}}" class="btn btn-sm btn-primary pull-right">All Brands/Partners</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{route('admin.brand.create')}}">
                        <div class="form-group">
                            <label for="name" class="col-md-3 control-label">Brand/Partner Name</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Laptops">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="website" class="col-md-3 control-label">Official Brand Website</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="website" name="website" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-3 col-md-9">
                                <button type="submit" class="btn btn-primary">Create Brand/Partner</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
