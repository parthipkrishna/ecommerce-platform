@extends('layouts.ecomm')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Product List</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('products.index') }}" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="Min Price">
            </div>
            <div class="col-md-3">
                <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Max Price">
            </div>
            <div class="col-md-3">
                <select name="availability" class="form-control">
                    <option value="">All</option>
                    <option value="in_stock" {{ request('availability') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                    <option value="out_of_stock" {{ request('availability') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    @php
        $user = session('user_id') ? \App\Models\User::find(session('user_id')) : null;
    @endphp

    @if($user && $user->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-secondary mb-3">+ Add Product</a>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th><th>Description</th><th>Price</th><th>Stock</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description }}</td>
                <td>₹{{ number_format($product->price, 2) }}</td>
                <td>
                    @if($product->stock_quantity > 0)
                        <span >In Stock</span>
                    @else
                        <span >Out of Stock</span>
                    @endif
                </td>
                <td>
                    @if($user)
                        @if($user->role === 'admin')
                            <a href="{{ route('products.edit', $product) }}" >Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        @else
                            @if($product->stock_quantity > 0)
                                <a href="{{ route('cart.add', $product->id) }}" class="btn btn-sm btn-primary">Add to Cart</a>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>Out of Stock</button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Login to Add</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($user && $user->role === 'admin')
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-black">Total Orders Placed</h5>
                    <h3>{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-black">Total Revenue Generated</h5>
                    <h3>₹{{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>
@endif


    {{ $products->links() }}
</div>
@endsection
