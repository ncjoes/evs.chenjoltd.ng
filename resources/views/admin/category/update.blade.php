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
                    Update Category Info.
                    <a href="{{route('admin.category.manage')}}" class="btn btn-sm btn-default pull-right">All Categories</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{$category->edit_url}}">
                        @csrf

                        <div class="form-group">
                            <div class="pic-container text-center">
                                <div class="padd-lg">
                                    <img class="img-responsive center-block cropper-destination photo" itemprop="image" src="{{$category->photo_url}}"
                                         alt="{{$category->photo_url}}" style=""/>
                                </div>
                                <div class="after text-center" style="padding-top: 2em;">
                                    <label class="btn btn-primary" for="photo">
                                        <span class="fa fa-camera"></span>
                                        <strong>
                                            @if(empty($category->photo))
                                                Upload Cover Image
                                            @else
                                                Change Cover Image
                                            @endif
                                        </strong>
                                    </label>
                                    <input class="hidden cropper-source" id="photo" type="file" data-handler="{{route('admin.category.image', ['category' => $category])}}"
                                           data-width="966" data-height="620" data-attribute="photo" data-preview="{{$category->photo_url}}" data-viewmode="0"
                                           accept=".png,.jpg,.jpeg"/>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Category Name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Laptops" value="{{$category->name}}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="billing_measure" class="col-md-2 control-label">Billing Measure</label>
                            <div class="col-md-10">
                                <select class="form-control" id="billing_measure" name="billing_measure" required>
                                    @foreach($billing_measures as $key=>$label)
                                        <option value="{{$key}}" @if($key==$category->billing_measure) selected @endif>{{strtoupper($key)}} ({{$label}})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cardinality" class="col-md-2 control-label">Cardinality</label>
                            <div class="col-md-10">
                                <input type="number" class="form-control" id="cardinality" name="cardinality" required value="{{$category->cardinality}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-sm btn-primary">Update Category Info.</button>
                                <a href="{{$category->public_url}}" target="_blank" class="btn btn-sm btn-secondary">View as Customer</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('_components.image-previewer')
@endsection
