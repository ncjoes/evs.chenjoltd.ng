@extends('layouts.admin')

@section('scripts')
    @parent
    <script src="{{asset('js/admin-basic-forms.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/cropper.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/preview.js')}}" type="text/javascript"></script>
    <script type="text/javascript">
        $(function () {
            $('[data-toggle="popover"]').popover({
                html: true,
                placement: 'bottom'
            });

            $('#myModal').on('shown.bs.modal', function (e) {

                $("#" + $(e.target).prop('id') + " select.chosen-select").each(function () {
                    $('#' + $(this).prop('id')).chosen();
                    $('div.chosen-container').attr('style', 'width:100%;');
                    $('input.default').attr('style', 'width:100%;');
                });
            });
        })
    </script>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8 col-lg-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Update Courier Info.
                    <a href="{{route('admin.courier.manage')}}" class="btn btn-sm btn-default pull-right">All Couriers</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{$courier->edit_url}}">
                        <div class="form-group">
                            <div class="pic-container text-center">
                                <div class="padd-lg">
                                    <img class="img-responsive center-block cropper-destination photo" itemprop="image" src="{{$courier->photo_url}}" alt="{{$courier->photo_url}}"
                                         style=""/>
                                </div>
                                <div class="after text-center" style="padding-top: 2em;">
                                    <label class="btn btn-primary" for="photo">
                                        <span class="fa fa-camera"></span>
                                        <strong>
                                            @if(empty($courier->photo))
                                                Upload Courier Logo/Photo
                                            @else
                                                Change Courier Logo/Photo
                                            @endif
                                        </strong>
                                    </label>
                                    <input class="hidden cropper-source" id="photo" type="file" data-handler="{{route('admin.courier.image', ['courier' => $courier])}}"
                                           data-width="64" data-height="64" data-attribute="photo" data-preview="{{$courier->photo_url}}" data-viewmode="0"
                                           accept=".png,.jpg,.jpeg"/>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="GIG Logistics" value="{{$courier->name}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="col-md-2 control-label">Phone</label>
                            <div class="col-md-10">
                                <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+234##########" value="{{$courier->phone}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="website" class="col-md-2 control-label">Website</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="website" name="website" placeholder="(Optional)" value="{{$courier->website}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tracking_url" class="col-md-2 control-label">Tracking Page URL</label>
                            <div class="col-md-10">
                                <input type="url" class="form-control" id="tracking_url" name="tracking_url" placeholder="(Optional)" value="{{$courier->tracking_url}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cardinality" class="col-md-2 control-label">Cardinality</label>
                            <div class="col-md-10">
                                <input type="number" class="form-control" id="cardinality" name="cardinality" required value="{{$courier->cardinality}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-sm btn-primary">Update Courier Info.</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <hr/>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-offset-2 col-lg-8">
            <form class="ajax-form" method="post" action="{{route('admin.courier.delete-route',['courier'=>$courier])}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                        <tr>
                            <th colspan="7" class="clearfix">
                                Courier Routes/Rules
                                <button class="pull-right btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#myModal">Add Route</button>
                            </th>
                        </tr>
                        <tr>
                            <th width="15%">Route Code</th>
                            <th>Delivery Time</th>
                            <th>Billing Measure</th>
                            <th>Unit Price</th>
                            <th>Coverage (Origins, Destinations)</th>
                            <th width="3%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($courier->routes as $route)
                            <tr>
                                <td><label for="i-{{$route->id}}">{{$route->code}}</label></td>
                                <td class="no-wrap">{{$route->delivery_time}} working days</td>
                                <td class="no-wrap">{{$route->getBillingMeasureLabel()}}</td>
                                <td class="no-wrap">{{$route->getUnitPriceStr()}}</td>
                                <td class="no-wrap">
                                    <button type="button" class="btn btn-link preview-btn" data-toggle="popover"
                                            title="Route Origins and Destinations"
                                            data-content="<b>Originating Regions:</b><br/>{{implode(',<br/>', $route->origins()->pluck('name')->all())}}<hr/><b>Destination
                                        Regions:</b><br/>{{implode(',<br/>', $route->destinations()->pluck('name')->all())}}">
                                        {{$origins_count = count($route->originating_regions)}} {{\Illuminate\Support\Str::plural('origin', $origins_count)}},
                                        {{$destinations_count = count($route->destination_regions)}} {{\Illuminate\Support\Str::plural('destination', $destinations_count)}}
                                    </button>
                                </td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$route->id}}" id="i-{{$route->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center"><strong>No routes have been defined for this courier.</strong></td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="6">
                                <div class="pull-right">
                                    <label for="action">With Selected?</label>
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" id="action" name="action">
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

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <form class="ajax-form" action="{{route('admin.courier.create-route', ['courier'=>$courier])}}" method="post">
            <div class="modal-dialog" style="min-width: 50%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title" id="myModalLabel">Add New Route/Rule</h4>
                    </div>
                    <div class="modal-body">

                        <div class="form-group row">
                            <label for="code" class="col-md-2 control-label">Route Code</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="code" name="code" required placeholder="GIG-LAG-EAST">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="originating_regions" class="col-md-2 control-label">Origins</label>
                            <div class="col-md-10">
                                <select class="form-control chosen-select" id="originating_regions" name="originating_regions[]" multiple required>
                                    @foreach($regions as $region)
                                        <option value="{{$region->id}}">{{$region->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="destination_regions" class="col-md-2 control-label">Destinations</label>
                            <div class="col-md-10">
                                <select class="form-control chosen-select" id="destination_regions" name="destination_regions[]" multiple required>
                                    @foreach($regions as $region)
                                        <option value="{{$region->id}}">{{$region->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="delivery_time" class="col-md-2 control-label">Delivery Time</label>
                            <div class="col-md-10">
                                <input type="number" class="form-control" id="delivery_time" name="delivery_time" required placeholder="(days)">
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

                        <div class="form-group row">
                            <label for="unit_price" class="col-md-2 control-label">Unit Price</label>
                            <div class="col-md-10">
                                <input type="number" class="form-control" id="unit_price" name="unit_price" required placeholder="1500">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Route</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @include('_components.image-previewer')
@endsection
