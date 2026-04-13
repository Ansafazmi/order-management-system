@extends('layouts.app')

@section('content')
    <h2>Place an Order</h2>

    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <h3>Products</h3>
        @foreach($products as $i => $product)
            <div style="margin-bottom:8px;">
                <strong>{{ $product->name }}</strong> — {{ number_format($product->price, 2) }} USD
                <div>In stock: {{ $product->stock }}</div>
                <label>Quantity:
                    <input type="number" name="items[{{ $i }}][id]" value="{{ $product->id }}" hidden>
                    <input type="number" name="items[{{ $i }}][qty]" min="0" value="0">
                </label>
            </div>
        @endforeach

        <button type="submit">Place Order</button>
    </form>
@endsection
