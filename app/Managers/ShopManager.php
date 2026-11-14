<?php
declare(strict_types=1);

namespace App\Managers;

use App\Models\Core\Address;
use App\Models\Core\Cart;
use App\Models\Core\Courier;
use App\Models\Core\Order;
use App\Models\Core\Product;
use App\Models\Core\Route;
use Illuminate\Http\Request;

abstract class ShopManager
{
    public static function getCart(Request $request)
    {
        /**
         * @var $user \App\Models\Auth\User
         */
        $user = $request->user();

        $cart_data = [
            'tracking_id' => $request->session()->token(),
            'products'    => [],
            'sub_total'   => 0,
            'status'      => Cart::S_OPEN,
        ];
        if (is_object($user)) {
            $cart_data['user_id'] = $user->id;

            /**
             * @var $shoppingCart Cart
             */
            $shoppingCart = Cart::query()->firstOrCreate(['user_id' => $user->id, 'status' => Cart::S_OPEN], $cart_data);
        } else {
            $shoppingCart = Cart::query()->firstOrCreate(['tracking_id' => $cart_data['tracking_id'], 'status' => Cart::S_OPEN], $cart_data);
        }

        return $shoppingCart;
    }

    public static function setCartUser(Cart $cart, Request $request): bool
    {
        $tracking_id = $request->session()->token();

        return is_object($user = $request->user())
            ? $cart->update(['user_id' => $user->id, 'tracking_id' => $tracking_id]) : $cart->update(['tracking_id' => $tracking_id]);
    }

    public static function addToCart(Cart $cart, Product $product, $quantity = 1): bool
    {
        $products               = $cart->products;
        $products[$product->id] = (int)$quantity;

        $cart->update(['products' => $products]);

        return $cart->updateSubTotal();
    }

    public static function removeFromCart(Cart $cart, Product $product): bool
    {
        $products = $cart->products;
        unset($products[$product->id]);

        $cart->update(['products' => $products]);

        return $cart->updateSubTotal();
    }

    public static function updateCart(Cart $cart, array $products): bool
    {
        $cart->update(['products' => $products]);

        return $cart->updateSubTotal();
    }

    public static function placeOrder(Cart $shoppingCart, Courier $courier, array $billingAddress, array $shippingAddress): Order
    {
        $taxes         = 0;
        $discount      = 0;
        $shipping_fees = 0;

        /**
         * @var Order $order
         */
        $order = Order::create([
            'user_id'          => $shoppingCart->user_id,
            'uuid'             => Order::generateUUID($shoppingCart->user->uuid),
            'products_count'   => $shoppingCart->getProducts()->count(),
            'sub_total'        => $shoppingCart->sub_total,
            'discount'         => $discount,
            'taxes'            => $taxes,
            'shipping_fees'    => $shipping_fees,
            'net_total'        => $shoppingCart->sub_total + $taxes - $discount + $shipping_fees,
            'billing_address'  => Address::summarize($billingAddress),
            'shipping_address' => Address::summarize($shippingAddress),
            'courier_id'       => $courier->id,
            'payment_details'  => [],
            'shipping_details' => [],
            'status'           => Order::S_UNPAID,
        ]);
        foreach ($shoppingCart->getProducts() as $product) {
            $order->products()->attach($product->id, ['quantity' => $shoppingCart->products[$product->id]]);
        }
        $shoppingCart->update(['status' => Cart::S_CLOSED]);

        return $order;
    }

    public static function calculateShippingFees(Courier $courier, array $products, $destination_id)
    {
        $product_groups = [];
        foreach ($products as $product_id => $product_quantity) {
            $product = Product::find($product_id);

            switch ($product->category->billing_measure) {
                case Route::BM_VOLUME :
                    $product_groups[Route::BM_VOLUME][$product_id] = $product_quantity;
                    break;
                case Route::BM_WEIGHT:
                    $product_groups[Route::BM_WEIGHT][$product_id] = $product_quantity;
                    break;
                case Route::BM_ITEM:
                    $product_groups[Route::BM_ITEM][$product_id] = $product_quantity;
                    break;
            }
        }

        $net_amount      = 0;
        $products_billed = 0;
        $duration        = [];

        foreach ($product_groups as $billing_measure => $group_products) {
            /**
             * @var Route $route
             */
            foreach ($courier->routes()->where('billing_measure', $billing_measure)->get() as $route) {
                if (in_array($destination_id, $route->destination_regions)) {
                    switch ($billing_measure) {
                        case Route::BM_VOLUME :
                            $net_amount      += $route->unit_price * Product::findMany(array_keys($group_products))->sum('volume') * array_sum($group_products);
                            $products_billed += count($group_products);
                            $duration[]      = $route->delivery_time;
                            break;
                        case Route::BM_WEIGHT:
                            $net_amount      += $route->unit_price * Product::findMany(array_keys($group_products))->sum('weight') * array_sum($group_products);
                            $products_billed += count($group_products);
                            $duration[]      = $route->delivery_time;
                            break;
                        case Route::BM_ITEM:
                            $net_amount      += $route->unit_price * count($group_products) * array_sum($group_products);
                            $products_billed += count($group_products);
                            $duration[]      = $route->delivery_time;
                            break;
                    }

                    break;
                }
            }
        }

        return ($products_billed == count($products) ? ['fees' => $net_amount, 'time' => (array_sum($duration) / count($duration))] : false);
    }
}