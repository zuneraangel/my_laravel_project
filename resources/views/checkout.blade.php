<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    

    <link rel="stylesheet" href="{{ asset('css/pages/checkout.css') }}">
</head>
<body class="p-3 p-md-5">
    <div class="container page-inline-style-1">

        <div class="topbar">
            <h2>Checkout</h2>
            <a href="{{ route('cart.view') }}" class="back-link">&larr; Back to Cart</a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="section-card p-4">
                    <h6 class="fw-semibold mb-3">Delivery Details</h6>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="customer_name" class="form-control"
       value="{{ old('customer_name', auth()->user()->name) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="customer_phone" class="form-control"
                                       value="{{ old('customer_phone') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email (optional)</label>
                                <input type="email" name="customer_email" class="form-control"
                                       value="{{ old('customer_email') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea name="customer_address" class="form-control" rows="3" required>{{ old('customer_address') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-brand w-100">Place Order</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="section-card p-4">
                    <h6 class="fw-semibold mb-3">Order Summary</h6>
                    @foreach($cart as $item)
                        <div class="summary-line">
                            <span>{{ $item['name'] }} x{{ $item['quantity'] }}</span>
                            <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                    <div class="summary-total">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
