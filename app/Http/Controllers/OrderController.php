<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderConfirmationMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function placeOrder()
    {
        $userId = session('user_id');
        $Carts = Cart::with('product')->where('user_id', $userId)->get();

        if ($Carts->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        foreach ($Carts as $item) {
            if ($item->quantity > $item->product->stock_quantity) {
                return back()->with('error', "Not enough stock for {$item->product->name}. Only {$item->product->stock_quantity} left.");
            }
        }

        DB::transaction(function () use ($userId, $Carts) {
            $total = 0;

            foreach ($Carts as $item) {
                $total += $item->product->price * $item->quantity;
            }

            $order = Order::create([
                'user_id' => $userId,
                'total_price' => $total,
            ]);

            foreach ($Carts as $item) {
                $product = $item->product;
                if ($product->stock_quantity >= $item->quantity) {
                    $product->decrement('stock_quantity', $item->quantity);
                } else {
                    throw new \Exception("Not enough stock for {$product->name}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);
            }
                  $user = User::find($userId);
                    if ($user && $user->email) {
                $user = User::find($userId);

                if ($user && $user->email) {
                    $to = $user->email;
                    $subject = "Order Confirmation - #{$order->id}";
                    $message = "Dear {$user->name},\n\nYour order has been placed successfully.\n\nOrder ID: {$order->id}\nTotal: ₹{$order->total_price}\n\nThank you for shopping with us!";
                    $headers = "From: yourstore@example.com\r\nReply-To: yourstore@example.com";

                    \Log::info("Simulated email sent to $to: $subject\n$message");
                    //mail($to, $subject, $message, $headers);


                }

            }
            Cart::where('user_id', $userId)->delete();
        
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }

    public function index()
    {
        $userId = session('user_id');
        $orders = Order::with('items.product')->where('user_id', $userId)->latest()->get();
        return view('orders.index', compact('orders'));
    }
}
