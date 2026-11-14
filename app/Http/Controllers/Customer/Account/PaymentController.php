<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{

    public function showPaymentMethods(Request $request)
    {
        return view('customer.account.payment-methods');
    }

}