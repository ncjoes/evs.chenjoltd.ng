<form method="get" action="{{route('shop.product.index')}}">
    <div class="form-group">
        <label class="sr-only" for="search">Your Name *</label>
        <div class="input-group input-group-lg">
            <input class="form-control form-control-lg" id="search" name="search" type="text" placeholder="Search Over {{number_format($products_count)}} Products"
                   value="{{old('search')}}" required>
            <div class="input-group-append">
                <button type="submit" class="btn btn-lg btn-primary input-group-btn">Search <i class="fa fa-search"></i></button>
            </div>
        </div>
    </div>
</form>
