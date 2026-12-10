
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    

    <link rel="stylesheet" href="{{ asset('css/pages/admin-customers-orders.css') }}">
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">My Orders</h2>
            <p class="text-muted mb-0">Welcome, {{ auth()->user()->name }}. Track your purchases here.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())

        <div class="order-card text-center p-5">
            <h4>No Orders Yet</h4>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">
                Start Shopping
            </a>
        </div>

    @else

        <div class="mb-3 text-muted">
            Total Orders: <strong>{{ $orders->count() }}</strong>
        </div>

        @foreach($orders as $order)

            <div class="order-card p-4 mb-4">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Order #{{ $order->order_number }}
                        </h5>

                        <small class="text-muted">
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </small>
                    </div>

                    <span class="status {{ strtolower($order->status) }}">
                        {{ $order->status }}
                    </span>

                </div>

                <hr>

                <h6 class="fw-bold mb-3">Order Items</h6>

                @foreach($order->items as $item)

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                        <div>
                            <strong>{{ $item->product_name }}</strong>
                            <div class="text-muted small">
                                Quantity: {{ $item->quantity }}
                            </div>
                        </div>

                        <div class="fw-semibold">
                            Rs. {{ number_format($item->subtotal, 2) }}
                        </div>

                    </div>

                @endforeach

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <strong>Total Amount</strong>
                    <h5 class="brand fw-bold mb-0">
                        Rs. {{ number_format($order->total_amount, 2) }}
                    </h5>
                </div>

            </div>

        @endforeach

    @endif

</div>

</body>
</html>
