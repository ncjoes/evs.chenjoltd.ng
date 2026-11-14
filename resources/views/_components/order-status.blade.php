@switch($order->status)
    @case(\App\Models\Core\Order::S_UNPAID)
    <h6 class="heading-xxxs text-muted">Order Date:</h6>
    <p class="mb-lg-0 font-size-sm font-weight-bold">
        <time datetime="{{$order->created_at->format('Y-m-d')}}">{{date_for_humans($order->created_at)}}</time>
    </p>
    @break
    @case(\App\Models\Core\Order::S_PAYMENT_OK)
    <h6 class="heading-xxxs text-muted">Payment Date:</h6>
    <p class="mb-lg-0 font-size-sm font-weight-bold">
        <time datetime="{{$order->paid_at->format('Y-m-d')}}">{{date_for_humans($order->paid_at)}}</time>
    </p>
    @break
    @case(\App\Models\Core\Order::S_SHIPPED_OUT)
    <h6 class="heading-xxxs text-muted">Date Shipped:</h6>
    <p class="mb-lg-0 font-size-sm font-weight-bold">
        <time datetime="{{$order->shipped_at->format('Y-m-d')}}">{{date_for_humans($order->shipped_at)}}</time>
        <br/>
        <span>{{$order->tracking_code}}</span>
    </p>
    @break
    @case(\App\Models\Core\Order::S_DELIVERED)
    <h6 class="heading-xxxs text-muted">Delivery Date:</h6>
    <p class="mb-lg-0 font-size-sm font-weight-bold">
        <time datetime="{{$order->delivered_at->format('Y-m-d')}}">{{date_for_humans($order->delivered_at)}}</time>
    </p>
    @break
    @default
    <h6 class="heading-xxxs text-muted">Last Updated:</h6>
    <p class="mb-lg-0 font-size-sm font-weight-bold">
        <time datetime="{{$order->updated_at->format('Y-m-d')}}">{{date_for_humans($order->updated_at)}}</time>
    </p>
@endswitch
