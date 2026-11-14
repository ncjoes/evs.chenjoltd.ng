<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function showWishList(Request $request)
    {
        $user     = $request->user();
        $products = $user->wishes()->paginate(6);

        return view('customer.account.wishlist', [
            'wishList' => $products,
        ]);
    }

    public function addToWishList(Request $request)
    {

    }
}