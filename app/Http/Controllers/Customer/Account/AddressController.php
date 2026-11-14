<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer\Account;

use App\Http\Controllers\Controller;
use App\Models\Core\Address;
use App\Models\ETC\Country;
use App\Models\ETC\Region;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function showAddresses(Request $request)
    {
        return view('customer.account.addresses');
    }

    public function showAddressUpdateForm(Request $request, Address $address)
    {
        abort_unless($address->user->is($request->user()), '403', 'Not Allowed!');

        $countries = Country::activeOnly()->get();
        $regions   = Region::all();

        return view('customer.account.edit-address', [
            'address'   => $address,
            'countries' => $countries,
            'regions'   => $regions,
        ]);
    }

    public function showNewAddressForm(Request $request)
    {
        $countries = Country::activeOnly()->get();
        $regions   = Region::all();

        return view('customer.account.add-address', [
            'countries' => $countries,
            'regions'   => $regions,
        ]);
    }

}