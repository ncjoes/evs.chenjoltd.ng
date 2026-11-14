@extends('layouts.customer')

@section('main')
    <nav class="my-5">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-0 font-size-xs text-gray-400">
                        <li class="breadcrumb-item"><a class="text-reset" href="{{route('shop.home')}}">Home</a></li>
                        <li class="breadcrumb-item active">Shop</li>
                    </ol>

                </div>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <div class="pt-7">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    @if(is_object($category))
                        <h3 class="mb-10 text-center">Shop - {{$category->name}}</h3>

                        <div style="background-image: url('{{$category->photo_url}}'); background-position: center; background-repeat: no-repeat; min-height: 480px;"></div>
                    @else
                        <h3 class="mb-10 text-center">Shop</h3>

                        <div class="flickity-buttons-lg flickity-buttons-offset px-lg-12" data-flickity='{"prevNextButtons": true}'>

                            @foreach($categories as $category)
                                <div class="col" style="max-width: 200px;">
                                    <div class="card">

                                        <img class="card-img-top" src="{{$category->photo_url}}" alt="...">

                                        <div class="card-body py-4 px-0 text-center">
                                            <a class="stretched-link text-body" href="{{$category->public_url}}">
                                                <strong>{{$category->name}} <small>({{ $category->products()->count() }})</small></strong>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            @endforeach

                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <section class="py-12">
        <div class="container">
            <div class="row">
                <div class="col-12">
                @include('_components.product-search-form')

                <!-- Filters -->
                    <div class="btn-group-justified btn-group-expand-lg mb-10" role="group">
                        <div class="btn-group dropdown">

                            <!-- Toggle -->
                            <button class="btn btn-sm btn-block btn-outline-border dropdown-toggle" data-toggle="dropdown" data-display="static">
                                Sort by
                            </button>

                            <form class="dropdown-menu" action="{{route('shop.product.index')}}" id="sortForm">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group-overflow">
                                            @foreach($sortOrders as $key=>$label)
                                                <div class="custom-control custom-control-text mb-3">
                                                    <input class="custom-control-input" id="sort-{{$key}}" name="sort" type="radio" value="{{$key}}"
                                                           @if($key==$query['sort']) checked @endif onchange="document.getElementById('sortForm').submit()">
                                                    <label class="custom-control-label" for="sort-{{$key}}">{{$label}}</label>
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="btn-group dropdown">

                            <!-- Toggle -->
                            <button class="btn btn-sm btn-block btn-outline-border dropdown-toggle" data-toggle="dropdown" data-display="static">
                                Category
                            </button>

                            <!-- Menu -->
                            <form class="dropdown-menu" action="{{route('shop.product.index')}}">
                                <div class="card">
                                    <div class="card-body">

                                        <!-- Form group -->
                                        <div class="form-group-overflow">
                                            @foreach($categories as $category)
                                                <div class="custom-control custom-checkbox mb-3">
                                                    <input class="custom-control-input cat-checkbox" id="c-{{$category->id}}" name="category[]" type="checkbox"
                                                           value="{{$category->id}}"
                                                           @if(in_array($category->id, $query['category'])) checked @endif>
                                                    <label class="custom-control-label" for="c-{{$category->id}}">{{$category->name}}</label>
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                    <div class="card-footer d-flex flex-nowrap border-top">
                                        <button class="btn btn-outline-dark btn-sm" type="button" onclick="checkAll('cat-checkbox')">* All</button>
                                        <button class="btn btn-dark btn-sm ml-2" type="submit">Show Results</button>
                                    </div>
                                </div>
                            </form>

                        </div>

                        <div class="btn-group dropdown">
                            <button class="btn btn-sm btn-block btn-outline-border dropdown-toggle" data-toggle="dropdown" data-display="static">
                                Brand
                            </button>

                            <form class="dropdown-menu" action="{{route('shop.product.index')}}">
                                <div class="card">
                                    <div class="card-body">
                                        <!-- Form group -->
                                        <div class="form-group-overflow">
                                            @foreach($brands as $brand)
                                                <div class="custom-control custom-checkbox mb-3">
                                                    <input class="custom-control-input brand-checkbox" id="b-{{$brand->id}}" name="brand[]" type="checkbox" value="{{$brand->id}}"
                                                           @if(in_array($brand->id, $query['brand'])) checked @endif>
                                                    <label class="custom-control-label" for="b-{{$brand->id}}">{{$brand->name}}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer d-flex flex-nowrap border-top">
                                    <button class="btn btn-outline-dark btn-sm" type="button" onclick="checkAll('brand-checkbox')">* All</button>
                                    <button class="btn btn-dark btn-sm ml-2" type="submit">Show Results</button>
                                </div>
                            </form>

                        </div>
                        <div class="btn-group dropdown">

                            <button class="btn btn-sm btn-block btn-outline-border dropdown-toggle" data-toggle="dropdown" data-display="static">
                                Price
                            </button>

                            <form class="dropdown-menu" action="{{route('shop.product.index')}}" onsubmit="return false;">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group-overflow align-items-center">
                                            @php
                                                $symbol = $defaultCurrency->symbol
                                            @endphp

                                            <div class="custom-control custom-control-text mb-3">
                                                <label class="custom-control-label" for="min_p">Minimum</label>
                                                <input type="number" name="min_price" id="min_p" class="form-control form-control-xs" placeholder="{{to_currency(500,$symbol)}}"
                                                       min="{{$min_price}}" max="{{$max_price}}" value="{{$query['min_price']}}">
                                            </div>

                                            <div class="custom-control custom-control-text mb-3">
                                                <label class="custom-control-label" for="max_p">Maximum</label>
                                                <input type="number" name="max_price" id="max_p" class="form-control form-control-xs" value="{{$query['max_price']}}"
                                                       min="{{$min_price}}" max="{{$max_price}}" placeholder="{{to_currency(2500000, $symbol)}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex flex-nowrap border-top">
                                        <button class="btn btn-outline-dark btn-sm" type="button" onclick="resetPriceForm()">
                                            Clear
                                        </button>
                                        <button class="btn btn-dark btn-sm ml-2" type="submit">
                                            Show Results
                                        </button>

                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach($results as $product)
                    <div class="col-12 col-md-4 col-lg-3">
                        @include('_components.product-card')
                    </div>
                @endforeach
            </div>
            <!-- Progress -->
            <div class="row justify-content-center mt-7">
                <div class="col-12">
                    <nav class="d-flex justify-content-center justify-content-md-center mt-10">
                        <div class="align-content-center">@if(count($results)) {{$results->links()}} @endif</div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
    @parent
    <script>
        function checkAll(className) {
            $('.' + className).prop('checked', true);
        }

        function resetPriceForm() {
            $('#min_p').val({{$min_price}});
            $('#max_p').val({{$max_price}});
        }
    </script>
@endsection