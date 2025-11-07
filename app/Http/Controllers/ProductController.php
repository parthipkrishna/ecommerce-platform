<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::query();

    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    if ($request->filled('availability')) {
        if ($request->availability === 'in_stock') {
            $query->where('stock_quantity', '>', 0);
        } elseif ($request->availability === 'out_of_stock') {
            $query->where('stock_quantity', '=', 0);
        }
    }

    $products = $query->paginate(10);

    $totalOrders = Order::count();
    $totalRevenue = Order::sum('total_price');

    return view('products.index', compact('products', 'totalOrders', 'totalRevenue'));
}


    public function create()
    {
        if (session('user_role') !== 'admin') {
            return redirect()->route('products.index')->with('error', 'Access denied.');
        }

        return view('products.create');
    }

    public function store(Request $request)
    {
        if (session('user_role') !== 'admin') {
            return redirect()->route('products.index')->with('error', 'Access denied.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        Product::create($request->only('name', 'description', 'price', 'stock_quantity'));

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        if (session('user_role') !== 'admin') {
            return redirect()->route('products.index')->with('error', 'Access denied.');
        }

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if (session('user_role') !== 'admin') {
            return redirect()->route('products.index')->with('error', 'Access denied.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product->update($request->only('name', 'description', 'price', 'stock_quantity'));

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if (session('user_role') !== 'admin') {
            return redirect()->route('products.index')->with('error', 'Access denied.');
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
