<!-- Nav -->
<nav class="mb-10 mb-md-0">
    <div class="list-group list-group-sm list-group-strong list-group-flush-x">
        <a class="list-group-item list-group-item-action dropright-toggle" href="{{route('account.order-history')}}">Orders</a>
        <a class="list-group-item list-group-item-action dropright-toggle" href="{{route('shop.cart.view')}}">My Cart</a>
        <a class="list-group-item list-group-item-action dropright-toggle " href="{{route('account.wishlist')}}">Wishlist</a>
        <a class="list-group-item list-group-item-action dropright-toggle " href="{{route('account.update-profile')}}">Personal Info</a>
        <a class="list-group-item list-group-item-action dropright-toggle " href="{{route('account.addresses')}}">Addresses</a>
    <!--
        <a class="list-group-item list-group-item-action dropright-toggle " href="{{route('account.payment-methods')}}">Payment Methods</a>
        -->
        @if($user->isAdmin())
            <a class="list-group-item list-group-item-action dropright-toggle " href="{{route('admin.dashboard')}}">Admin. Dashboard</a>
        @endif
        <a class="list-group-item list-group-item-action dropright-toggle logout-button" href="#!">Logout</a>
    </div>
</nav>
