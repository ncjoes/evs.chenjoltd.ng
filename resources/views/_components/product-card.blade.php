<div class="card mb-7 border-2 border-light">

    @if($product->hasBadge())
        <div class="badge badge-dark card-badge card-badge-left text-uppercase">{{$product->badge}}</div>
    @endif

    <div class="card-img">

        <a class="card-img-hover" href="{{$product->public_url}}">
            <img class="card-img-top card-img-back" src="{{$product->photo2_url}}" alt="...">
            <img class="card-img-top card-img-front" src="{{$product->photo1_url}}" alt="...">
        </a>

        <div class="card-actions">
          <span class="card-action">
            <a class="btn btn-xs btn-circle btn-white-primary" href="{{$product->public_url}}"><i class="fe fe-eye"></i></a>
          </span>

            <span class="card-action">
                @if(array_key_exists($product->id, $shoppingCart->products))
                    <button class="btn btn-xs btn-circle btn-white-primary focus active" disabled data-action="add-to-cart" data-id="{{$product->id}}" data-toggle="button">
                        <i class="fe fe-shopping-cart"></i>
                    </button>
                @else
                    <form class="ajax-form-add-to-cart" method="post" action="{{route('shop.cart.add-item')}}" onsubmit="return false;">
                        <input type="hidden" name="product_id" value="{{$product->id}}">
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-xs btn-circle btn-white-primary" type="submit" data-toggle="button">
                          <i class="fe fe-shopping-cart"></i>
                        </button>
                    </form>
                @endif
          </span>

            <span class="card-action">
            <button class="btn btn-xs btn-circle btn-white-primary add-to-wishlist" data-action="add-to-wishlist" data-id="{{$product->id}}" data-toggle="button">
              <i class="fe fe-heart"></i>
            </button>
          </span>
        </div>

    </div>

    <div class="card-body px-0 text-center">
        <div class="font-size-xs">
            <a class="text-muted" href="{{$product->category->public_url}}">{{$product->category->name}}</a>
        </div>
        <div class="font-weight-bold">
            <a class="text-body" href="{{$product->public_url}}">{{$product->name}}</a>
        </div>
        <!--<div class="font-weight-bold text-muted">{{$product->getPrizeStr()}}</div>-->
    </div>

</div>
