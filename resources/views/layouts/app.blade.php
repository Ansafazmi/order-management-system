<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Order Management</title>
</head>
<body>
    <nav>
        <a href="{{ route('orders.index') }}">Orders</a> |
        <a href="{{ route('orders.create') }}">Place Order</a>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
