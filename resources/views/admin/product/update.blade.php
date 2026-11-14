@extends('layouts.admin')

@section('scripts')
    @parent
    <script type="text/javascript" src="{{asset('js/admin-basic-forms.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/cropper.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/preview.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin-fileupload.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin-wysihtml.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Update Product Data
                    <a href="{{route('admin.product.manage')}}" class="btn btn-sm btn-primary pull-right">All Products</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{$product->edit_url}}">
                        <div class="row form-group">
                            <div class="col-md-6">
                                <div class="pic-container text-center">
                                    <div class="padd-lg">
                                        <img class="img-responsive center-block cropper-destination photo1" itemprop="image" src="{{$product->photo1_url}}"
                                             alt="{{$product->photo1_url}}" style=""/>
                                    </div>
                                    <div class="after text-center" style="padding-top: 2em;">
                                        <label class="btn btn-primary" for="photo1">
                                            <span class="fa fa-camera"></span>
                                            <strong>
                                                @if(empty($product->photo1))
                                                    Upload Cover Image
                                                @else
                                                    Change Cover Image
                                                @endif
                                            </strong>
                                        </label>
                                        <input class="hidden cropper-source" id="photo1" type="file" data-handler="{{route('admin.product.image', ['product' => $product])}}"
                                               data-width="540" data-height="640" data-attribute="photo1" data-preview="{{$product->photo1_url}}" data-viewmode="0"
                                               accept=".png,.jpg,.jpeg"/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pic-container text-center">
                                    <div class="padd-lg">
                                        <img class="img-responsive center-block cropper-destination photo2" itemprop="image" src="{{$product->photo2_url}}"
                                             alt="{{$product->photo2_url}}" style=""/>
                                    </div>
                                    <div class="after text-center" style="padding-top: 2em;">
                                        <label class="btn btn-primary" for="photo2">
                                            <span class="fa fa-camera"></span>
                                            <strong>
                                                @if(empty($product->photo2))
                                                    Upload Cover Image
                                                @else
                                                    Change Cover Image
                                                @endif
                                            </strong>
                                        </label>
                                        <input class="hidden cropper-source" id="photo2" type="file" data-handler="{{route('admin.product.image', ['product' => $product])}}"
                                               data-width="540" data-height="640" data-attribute="photo2" data-preview="{{$product->photo2_url}}"
                                               accept=".png,.jpg,.jpeg"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Product name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Lenovo Flex 5" value="{{$product->name}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-md-2 control-label">Price</label>
                            <div class="col-md-10">
                                <input type="number" class="form-control" id="price" name="price" placeholder="260,000" value="{{$product->price}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description" class="col-md-2 control-label">Description</label>
                            <div class="col-md-10">
                                <textarea name="description" id="description" class="form-control wysihtml"
                                          placeholder="describe the product specs in detail" rows="5">{{$product->description}}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="category" class="col-md-2 control-label">Category</label>
                            <div class="col-md-10">
                                <select name="category" id="category" required class="form-control form-control-sm chosen-select">
                                    <option></option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}" @if($category->id==$product->category_id) selected @endif>{{$category->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="brand" class="col-md-2 control-label">Brand/Manufacturer</label>
                            <div class="col-md-4">
                                <select name="brand" id="brand" required class="form-control form-control-sm chosen-select">
                                    <option></option>
                                    @foreach($brands as $brand)
                                        <option value="{{$brand->id}}" @if($brand->id==$product->brand_id) selected @endif>{{$brand->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <label for="m_year" class="col-md-2 control-label">Year Manufactured</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="m_year" name="manufacture_year" placeholder="2021" required value="{{$product->manufacture_year}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="popularity" class="col-md-2 control-label">Popularity</label>
                            <div class="col-md-4">
                                <input type="number" class="form-control" id="popularity" name="popularity" placeholder="Default is 0" min="0" max="100"
                                       value="{{$product->popularity}}">
                                <p class="text-muted small">Number between 0-100. Updated automatically, periodically.</p>
                            </div>

                            <label for="badge" class="col-md-2 control-label">Badge/Tag</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="badge" name="badge" placeholder="catch word (optional)" value="{{$product->badge}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="weight" class="col-md-2 control-label">Weight (KG)</label>
                            <div class="col-md-4">
                                <input type="number" class="form-control" id="weight" name="weight" placeholder="(KG)" min="0" step="0.001" value="{{$product->weight}}">
                                <p class="text-muted small">Net weight of product, with factory packaging.</p>
                            </div>

                            <label for="dimensions" class="col-md-2 control-label">Dimensions</label>
                            <div class="col-md-4">
                                <input class="form-control" id="dimensions" name="dimensions" placeholder="4.5m x 1.9m x 1.4m" value="{{$product->dimensions}}">
                                <p class="text-muted small">Net (L x W x H) of product, with factory packaging where applicable.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="on_display" class="col-md-2 control-label">Addition Meta Data</label>
                            <div class="col-md-10">
                                <textarea id="meta_data" class="form-control" name="meta_data" placeholder="label: value" rows="10">{{$product->meta_data_as_text}}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="on_display" class="col-md-2 control-label">On Display?</label>
                            <div class="col-md-10">
                                <input id="on_display" class="" name="on_display" type="checkbox" @if($product->on_display) checked @endif>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-primary">Update Product Info.</button>
                                <a href="{{$product->public_url}}" target="_blank" class="btn btn-sm btn-secondary">View as Customer</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @include('_components.jquery-file-upload',[
                'uploadUrl' => route('admin.product.media.upload',['product'=>$product->getRouteKey()]),
                'files' => $product->media()->paginate(),
                'accept_formats' => '.jpg,.jpeg,.png',
            ])
        </div>
    </div>

    @include('_components.image-previewer')
@endsection
