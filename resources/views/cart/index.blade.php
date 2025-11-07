@extends('layouts.ecomm')

@section('content')
<div class="container">
    <h2>Your Shopping Cart</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div style="color: red; margin-bottom: 10px;">{{ session('error') }}</div>
    @endif

    @if($cartItems->isEmpty())
        <p>Your cart is empty.</p>
    @else
    <table border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Total (₹)</th>
                <th>Stock Info</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($cartItems as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ number_format($item->product->price, 2) }}</td>

                <td>
                    <form action="{{ route('cart.update', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="number" name="quantity" 
                               value="{{ $item->quantity }}" 
                               min="1"
                               max="{{ $item->product->stock_quantity }}"
                               {{ $item->product->stock_quantity == 0 ? 'disabled' : '' }}>
                        <button type="submit" {{ $item->product->stock_quantity == 0 ? 'disabled' : '' }}>Update</button>
                    </form>
                </td>

                <td>{{ number_format($item->product->price * $item->quantity, 2) }}</td>

                <td>
                    @if($item->product->stock_quantity == 0)
                        <span style="color: red;">Out of stock</span>
                    @elseif($item->product->stock_quantity < 5)
                        <span style="color: orange;">Only {{ $item->product->stock_quantity }} left</span>
                    @else
                        <span style="color: green;">In stock</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('cart.remove', $item->id) }}" 
                       onclick="return confirm('Remove this item from cart?')">Remove</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <br>

    @php
        $outOfStock = $cartItems->contains(fn($i) => $i->product->stock_quantity == 0);
    @endphp

    <form action="{{ route('order.place') }}" method="POST">
        @csrf
        <button type="submit" {{ $outOfStock ? 'disabled' : '' }} class="btn btn-secondary">Place Order</button>
    </form>

    @if($outOfStock)
        <p style="color: red;">⚠ You have out-of-stock items in your cart. Remove them to continue.</p>
    @endif

    @endif
</div>
@endsection
