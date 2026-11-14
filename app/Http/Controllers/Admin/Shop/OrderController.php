<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Shop;

use App\Http\Controllers\Controller;
use App\Models\Core\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function manage(Request $request)
    {
        $search   = $request->get('search');
        $per_page = $request->get('per_page', 25);
        $status   = $request->get('status');

        $order_statuses = Order::statuses();

        $results = Order::query()->orderByDesc('created_at');
        $results = in_array($status, array_keys($order_statuses)) ? $results->where('status', $status) : $results;
        $results = !is_null($search) ? $results->where('uuid', 'LIKE', '%' . $search . '%')
                                               ->orWhere('billing_address', 'LIKE', '%' . $search . '%')
                                               ->orWhere('shipping_address', 'LIKE', '%' . $search . '%') : $results;

        $net_count    = Order::query()->count();
        $result_count = $results->count();
        $results      = $results->paginate($per_page);

        return view('admin.order.manage', [
            'orders'       => $results,
            'net_count'    => $net_count,
            'result_count' => $result_count,
            'statuses'     => $order_statuses,
            'filter'       => [
                'search'   => $search,
                'per_page' => $per_page,
                'status'   => $status,
            ],
        ]);
    }

    public function view(Request $request, Order $order)
    {
        return view('admin.order.view', ['order' => $order]);
    }
}