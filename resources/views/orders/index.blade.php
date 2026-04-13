@extends('layouts.app')

@section('content')
    <h2>Orders</h2>

    @if($orders->isEmpty())
        <p>No orders yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ optional($order->user)->email ?? $order->user_id }}</td>
                        <td>{{ $order->total_amount }}</td>
                        <td>
                            <ul>
                                @foreach($order->items as $item)
                                    <li>
                                        <strong>{{ optional($item->product)->name ?? 'Product #'.$item->product_id }}</strong>
                                        — qty {{ $item->quantity }} @ {{ number_format($item->price, 2) }}
                                        (subtotal: {{ number_format($item->quantity * $item->price, 2) }})
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}
    @endif
@endsection
