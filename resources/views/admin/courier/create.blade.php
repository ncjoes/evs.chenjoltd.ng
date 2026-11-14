@extends('layouts.admin')

@section('scripts')
    @parent
    <script src="{{asset('js/admin-basic-forms.js')}}" type="text/javascript"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6 col-md-offset-2 col-lg-6 col-lg-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Create Courier
                    <a href="{{route('admin.courier.manage')}}" class="btn btn-sm btn-primary pull-right">All Couriers</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{route('admin.courier.create')}}">

                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="GIG Logistics">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="col-md-2 control-label">Phone</label>
                            <div class="col-md-10">
                                <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+234##########">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="website" class="col-md-2 control-label">Website</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="website" name="website" placeholder="(Optional)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tracking_url" class="col-md-2 control-label">Tracking Page URL</label>
                            <div class="col-md-10">
                                <input type="url" class="form-control" id="tracking_url" name="tracking_url" placeholder="(Optional)">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-primary">Create Courier</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
