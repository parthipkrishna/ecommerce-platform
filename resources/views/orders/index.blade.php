@extends('layouts.ecomm')

@section('content')
<h2> Orders</h2>

@if($orders->isEmpty())
    <p>No orders yet.</p>
@else
@foreach($orders as $order)
<div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
    <p><strong>Total:</strong> ₹{{ $order->total_price }}</p>
    <table border="1" cellpadding="8">
        <tr>
            <th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th>
        </tr>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->quantity * $item->price }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endforeach
@endif
@endsection
