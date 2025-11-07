@extends('layouts.ecomm')

@section('content')
<div class="container">
    <h2>Add Product</h2>

    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
    <label>Price</label>
        <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price') }}" required>
        @error('price')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
        <div class="mb-3">
            <label>Stock Quantity</label>
            <input name="stock_quantity" type="number" class="form-control" required>
            @error('stock_quantity')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
