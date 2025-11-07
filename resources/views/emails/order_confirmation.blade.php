<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px;">
    <div style="background: #fff; padding: 20px; border-radius: 8px;">
        <h2>Thank you for your order, {{ $order->user->name ?? 'Customer' }}!</h2>
        <p>We’ve received your order and are processing it now.</p>

        <h4>Order Details:</h4>
        <table width="100%" border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr style="background: #eee;">
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price (₹)</th>
                    <th>Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total Amount: ₹{{ number_format($order->total_amount, 2) }}</strong></p>
        <p>We’ll notify you when your order is shipped.</p>

        <p style="color:#666;">Thanks for shopping with us!</p>
    </div>
</body>
</html>
