@extends('layouts.ecomm')

@section('content')
<div class="container">
    <h2>Edit Product</h2>

    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Name</label>
            <input name="name" value="{{ $product->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input name="price" type="number" step="0.01" value="{{ $product->price }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Stock Quantity</label>
            <input name="stock_quantity" type="number" value="{{ $product->stock_quantity }}" class="form-control" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
