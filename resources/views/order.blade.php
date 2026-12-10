<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Place Your Order</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    

    <link rel="stylesheet" href="{{ asset('css/pages/order.css') }}">
</head>
<body class="pb-5">

    <div class="page-header text-center">
        <div class="container">
            <h2>Place Your Order</h2>
            <p>Pick what you need and we'll take care of the rest</p>
        </div>
    </div>

    <div class="container page-inline-style-1">

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('order.store') }}" method="POST" id="orderForm">
            @csrf

            <div class="row g-4">
                <div class="col-lg-7">

                    <!-- PRODUCT SELECTION -->
                    <div class="section-card p-4 mb-4">
                        <div class="section-title mb-3">
                            <span class="badge-dot"></span> Choose Products
                        </div>

                        @forelse($products as $product)
                            <div class="product-row">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb" alt="{{ $product->name }}">
                                @else
                                    <div class="product-thumb-placeholder">No image</div>
                                @endif

                                <div class="flex-grow-1">
                                    <div class="product-name">{{ $product->name }}</div>
                                    @if($product->description)
                                        <div class="product-desc">{{ Str::limit($product->description, 55) }}</div>
                                    @endif
                                </div>

                                <div class="product-price">${{ number_format($product->price, 2) }}</div>

                                <div class="qty-control">
                                    <button type="button" onclick="stepQty({{ $product->id }}, -1)">&minus;</button>
                                    <input type="number" min="0"
                                           id="qty-{{ $product->id }}"
                                           name="products[{{ $product->id }}]"
                                           value="{{ old('products.' . $product->id, 0) }}"
                                           data-price="{{ $product->price }}"
                                           data-name="{{ $product->name }}"
                                           oninput="recalcSummary()">
                                    <button type="button" onclick="stepQty({{ $product->id }}, 1)">&plus;</button>
                                </div>
                            </div>
                            @if(!$loop->last) <hr class="text-muted opacity-25 my-1"> @endif
                        @empty
                            <p class="empty-hint mb-0">No products available right now.</p>
                        @endforelse
                    </div>

                    <!-- CUSTOMER DETAILS -->
                    <div class="section-card p-4">
                        <div class="section-title mb-3">
                            <span class="badge-dot"></span> Your Details
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="customer_name" class="form-control"
                                   value="{{ old('customer_name') }}" required>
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

                        <div class="mb-0">
                            <label class="form-label">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- ORDER SUMMARY -->
                <div class="col-lg-5">
                    <div class="section-card p-4 summary-sticky">
                        <div class="section-title mb-3">
                            <span class="badge-dot"></span> Order Summary
                        </div>

                        <div id="summaryLines">
                            <p class="empty-hint" id="emptyHint">No items selected yet.</p>
                        </div>

                        <div class="summary-total">
                            <span>Total</span>
                            <span id="summaryTotal">$0.00</span>
                        </div>

                        <button type="submit" class="btn btn-brand w-100 mt-4">Submit Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function stepQty(id, delta) {
            const input = document.getElementById('qty-' + id);
            let val = parseInt(input.value || 0) + delta;
            if (val < 0) val = 0;
            input.value = val;
            recalcSummary();
        }

        function recalcSummary() {
            const inputs = document.querySelectorAll('#orderForm input[type="number"]');
            const summaryLines = document.getElementById('summaryLines');
            const emptyHint = document.getElementById('emptyHint');
            let total = 0;
            let html = '';

            inputs.forEach(input => {
                const qty = parseInt(input.value || 0);
                if (qty > 0) {
                    const price = parseFloat(input.dataset.price);
                    const name = input.dataset.name;
                    const subtotal = price * qty;
                    total += subtotal;
                    html += `<div class="summary-line"><span>${name} x${qty}</span><span>$${subtotal.toFixed(2)}</span></div>`;
                }
            });

            summaryLines.innerHTML = html || '<p class="empty-hint" id="emptyHint">No items selected yet.</p>';
            document.getElementById('summaryTotal').textContent = '$' + total.toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', recalcSummary);
    </script>

</body>
</html>
