<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmed</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    

    <link rel="stylesheet" href="{{ asset('css/pages/order-success.css') }}">
</head>
<body class="pb-5">

    <div class="page-header">
        <div class="check-circle">✓</div>
        <h3 class="fw-bold mb-1">Thank you, {{ $order->customer_name }}!</h3>
        <p class="mb-0 page-inline-style-1">Your order has been placed successfully</p>
    </div>

    <div class="container page-inline-style-2">
        <div class="section-card p-4 text-center mb-4">
            <div class="text-muted small">Order Number</div>
            <div class="order-number fs-5">{{ $order->order_number }}</div>
            <div class="mt-3">
    <span class="text-muted small">Order Status</span>
    <div class="badge bg-warning text-dark">
        {{ ucfirst($order->status) }}
    </div>
</div>
        </div>

        <div class="section-card p-4">
            <h6 class="fw-semibold mb-3">Order Summary</h6>
            @foreach($order->items as $item)
                <div class="summary-line">
                    <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
                    <span>${{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
            <div class="summary-total">
                <span>Total</span>
                <span>${{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="text-center mt-4">
           <a href="{{ route('shop') }}" class="btn btn-brand">Continue Shopping</a>
        </div>
    </div>

</body>
</html>
