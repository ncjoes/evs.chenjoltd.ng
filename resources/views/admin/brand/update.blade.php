@extends('layouts.admin')

@section('scripts')
    @parent
    <script src="{{asset('js/admin-basic-forms.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/cropper.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/preview.js')}}" type="text/javascript"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Update Brand/Partner Info.
                    <a href="{{route('admin.brand.manage')}}" class="btn btn-sm btn-default pull-right">All Brands/Partners</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{$brand->edit_url}}">
                        <div class="form-group">
                            <div class="pic-container text-center">
                                <div class="padd-lg">
                                    <img class="img-responsive center-block cropper-destination photo" itemprop="image" src="{{$brand->photo_url}}"
                                         alt="{{$brand->photo_url}}" style=""/>
                                </div>
                                <div class="after text-center" style="padding-top: 2em;">
                                    <label class="btn btn-primary" for="photo">
                                        <span class="fa fa-camera"></span>
                                        <strong>
                                            @if(empty($product->photo))
                                                Upload Brand/Partner Logo
                                            @else
                                                Change Brand/Partner Image
                                            @endif
                                        </strong>
                                    </label>
                                    <input class="hidden cropper-source" id="photo" type="file" data-handler="{{route('admin.brand.image', ['brand' => $brand])}}"
                                           data-width="324" data-height="128" data-attribute="photo" data-preview="{{$brand->photo_url}}" data-viewmode="0"
                                           accept=".png,.jpg,.jpeg"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Brand/Partner Name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Laptops" value="{{$brand->name}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="website" class="col-md-2 control-label">Official Brand Website</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="website" name="website" required value="{{$brand->website}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-sm btn-primary">Update Info.</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('_components.image-previewer')
@endsection
