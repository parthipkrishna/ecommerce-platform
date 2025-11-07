<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
   public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', session('user_id'))->get();
        return view('cart.index', compact('cartItems'));
    }

    public function add(Request $request, $productId)
    {
        $userId = session('user_id');
        if (!$userId) return redirect()->route('login');

        $item = Cart::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $item = Cart::findOrFail($id);
        $item->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated!');
    }

    public function remove($id)
    {
        Cart::findOrFail($id)->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}
