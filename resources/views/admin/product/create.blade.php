@extends('layouts.admin')

@section('scripts')
    @parent
    <script type="text/javascript" src="{{asset('js/admin-basic-forms.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin-wysihtml.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6 col-md-offset-2 col-lg-6 col-lg-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Create Product
                    <a href="{{route('admin.product.manage')}}" class="btn btn-sm btn-primary pull-right">All Products</a>
                </div>
                <div class="panel-body">
                    <form class="form-horizontal ajax-form" method="POST" action="{{route('admin.product.create')}}">
                        <div class="form-group">
                            <label for="name" class="col-md-2 control-label">Product name</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Lenovo Flex 5">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-md-2 control-label">Price</label>
                            <div class="col-md-10">
                                <input type="number" class="form-control" id="price" name="price" placeholder="260,000">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description" class="col-md-2 control-label">Description</label>
                            <div class="col-md-10">
                                <textarea name="description" id="description" class="form-control wysihtml" rows="12" placeholder="describe the product specs in detail"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="category" class="col-md-2 control-label">Category</label>
                            <div class="col-md-10">
                                <select name="category" id="category" required class="form-control form-control-sm chosen-select">
                                    <option></option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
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
                                        <option value="{{$brand->id}}">{{$brand->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <label for="m_year" class="col-md-2 control-label">Year Manufactured</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="m_year" name="manufacture_year" placeholder="2021" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="popularity" class="col-md-2 control-label">Popularity</label>
                            <div class="col-md-4">
                                <input type="number" class="form-control" id="popularity" name="popularity" placeholder="Default is 0" min="0" max="100">
                                <p class="text-muted small">Number between 0-100. Updated automatically, periodically.</p>
                            </div>

                            <label for="badge" class="col-md-2 control-label">Badge/Tag</label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="badge" name="badge" placeholder="catch word (optional)">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="weight" class="col-md-2 control-label">Weight (KG)</label>
                            <div class="col-md-4">
                                <input type="number" class="form-control" id="weight" name="weight" placeholder="(KG)" min="0" step="0.001">
                                <p class="text-muted small">Net weight of product, with factory packaging.</p>
                            </div>

                            <label for="dimensions" class="col-md-2 control-label">Dimensions</label>
                            <div class="col-md-4">
                                <input class="form-control" id="dimensions" name="dimensions" placeholder="4.5m x 1.9m x 1.4m">
                                <p class="text-muted small">Net (L x W x H) of product, with factory packaging where applicable.</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-primary">Create Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
