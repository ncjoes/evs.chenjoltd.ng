<!-- Shopping Cart -->
<div class="modal fixed-right fade" id="modalShoppingCart" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-vertical" role="document">

        @if(count($shoppingCart->products))
            <div class="modal-content">
                <!-- Close -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i class="fe fe-x" aria-hidden="true"></i>
                </button>

                <!-- Header-->
                <div class="modal-header line-height-fixed font-size-lg">
                    <strong class="mx-auto">
                        Your Cart <span data-cart-items="{{count($shoppingCart->products)}}"><i class="fe fe-shopping-cart"></i></span>
                    </strong>
                </div>

                <!-- List group -->
                <ul class="list-group list-group-lg list-group-flush">
                    @foreach($shoppingCart->getProducts() as $product)
                        <li class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <a href="{{$product->public_url}}">
                                        <img class="img-fluid" src="{{$product->photo1_url}}" alt="{{$product->name}}">
                                    </a>
                                </div>
                                <div class="col-8">
                                    <p class="font-size-sm font-weight-bold mb-6">
                                        <a class="text-body" href="{{$product->public_url}}">{{$product->name}}</a> <br>
                                        <span class="text-muted">{{$product->getPrizeStr()}}</span>
                                    </p>

                                    <!--Footer -->
                                    <div class="d-flex align-items-center">
                                        <input class="form-control form-control-xxs w-25" type="number" name="quantity[{{$product->id}}]"
                                               value="{{$shoppingCart->products[$product->id]}}" readonly>

                                        <!-- Remove -->
                                        <a class="font-size-xs text-gray-400 ml-auto" href="#!" data-action="remove-from-cart" data-id="{{$product->id}}">
                                            <i class="fe fe-x"></i> Remove
                                        </a>

                                    </div>

                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <!-- Footer -->
                <div class="modal-footer line-height-fixed font-size-sm bg-light mt-auto">
                    <strong>Subtotal</strong> <strong class="ml-auto">{{$shoppingCart->getSubTotalStr()}}</strong>
                </div>

                <!-- Buttons -->
                <div class="modal-body">
                    <a class="btn btn-block btn-dark" href="{{route('shop.cart.checkout')}}">Continue to Checkout</a>
                    <a class="btn btn-block btn-outline-dark" href="{{route('shop.cart.view')}}">View Cart</a>
                </div>

            </div>
        @else

            <div class="modal-content">

                <!-- Close -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i class="fe fe-x" aria-hidden="true"></i>
                </button>

                <!-- Header-->
                <div class="modal-header line-height-fixed font-size-lg">
                    <strong class="mx-auto">Your Cart (0)</strong>
                </div>

                <!-- Body -->
                <div class="modal-body flex-grow-0 my-auto">

                    <!-- Heading -->
                    <h6 class="mb-7 text-center">Your cart is empty 😞</h6>

                    <!-- Button -->
                    <a class="btn btn-block btn-outline-dark" data-dismiss="modal" href="{{route('shop.product.index')}}">
                        Continue Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
