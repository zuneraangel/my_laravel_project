<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    

    <link rel="stylesheet" href="{{ asset('css/pages/cart.css') }}">
</head>
<body class="p-5">
    <div class="container page-inline-style-1">

        <div class="topbar">
            <h2>Your Cart</h2>
            <a href="{{ route('shop') }}" class="back-link">&larr; Continue Shopping</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
         

        @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
        @if(empty($cart))
            <div class="section-card p-5 text-center">
                <p class="text-muted mb-3">Your cart is empty.</p>
                <a href="{{ route('shop') }}" class="btn btn-brand">Browse Products</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="section-card p-4">
                        @foreach($cart as $productId => $item)
                            <div class="cart-item">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="cart-thumb">
                                @else
                                    <img src="https://placehold.co/100x100?text=No+Image" class="cart-thumb">
                                @endif

                                <div class="flex-grow-1">
                                    <div class="item-name">{{ $item['name'] }}</div>
                                    <div class="item-price">${{ number_format($item['price'], 2) }} each</div>
                                    <form action="{{ route('cart.remove', $productId) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="remove-btn">Remove</button>
                                    </form>
                                </div>

                                <form action="{{ route('cart.update', $productId) }}" method="POST" class="qty-control">
                                    @csrf @method('PUT')
                                    <input type="number" name="quantity" min="1" value="{{ $item['quantity'] }}"
                                           onchange="this.form.submit()">
                                </form>

                                <div class="subtotal">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="section-card p-4">
                        <h6 class="fw-semibold mb-3">Order Total</h6>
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
                        <a href="{{ route('checkout.show') }}" class="btn btn-brand w-100 mt-4">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
