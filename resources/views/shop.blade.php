
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Shop | E-Commerce</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    

    <link rel="stylesheet" href="{{ asset('css/pages/shop.css') }}">
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar py-3">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">

            <a href="{{ route('shop') }}" class="brand-name text-decoration-none">
                My E-Shop
            </a>

            <div class="d-flex gap-2 align-items-center">

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="nav-btn dashboard-btn">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="nav-btn dashboard-btn">
                        Login
                    </a>
                @endauth

                <a href="{{ route('cart.view') }}"
                   class="nav-btn cart-btn">
                    🛒 Cart

                    @if(($cartCount ?? 0) > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

            </div>
        </div>
    </nav>


    {{-- MAIN CONTENT --}}
    <div class="container">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="alert alert-danger mt-3">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- SHOP HEADER --}}
        <div class="shop-header">
            <h1>Discover Our Products</h1>
            <p>Find your favorite products and shop with us.</p>
        </div>


        {{-- PRODUCT GRID --}}
        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                    <div class="card product-card">

                        {{-- PRODUCT IMAGE --}}
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="product-image"
                                 alt="{{ $product->name }}">
                        @else
                            <img src="https://placehold.co/600x400?text=No+Image"
                                 class="product-image"
                                 alt="No product image">
                        @endif


                        {{-- PRODUCT DETAILS --}}
                        <div class="card-body d-flex flex-column">

                            <h5 class="product-name mb-2">
                                {{ $product->name }}
                            </h5>

                            <div class="price mb-2">
                                ${{ number_format($product->price, 2) }}
                            </div>

                            <p class="description">
                                {{ \Illuminate\Support\Str::limit($product->description ?? 'No description available.', 90) }}
                            </p>


                            {{-- ADD TO CART --}}
                            <form action="{{ route('cart.add', $product->id) }}"
                                  method="POST"
                                  class="mt-auto">

                                @csrf

                                <div class="d-flex gap-2">

                                    <input type="number"
                                           name="quantity"
                                           value="1"
                                           min="1"
                                           class="form-control quantity-input"
                                           required>

                                    <button type="submit"
                                            class="add-cart-btn flex-grow-1">
                                        Add to Cart
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>

            @empty

                {{-- WHEN THERE ARE NO PRODUCTS --}}
                <div class="col-12">

                    <div class="empty-box shadow-sm">
                        <h4>No Products Available</h4>

                        <p class="mb-0">
                            We haven't added any products yet. Please check back later.
                        </p>
                    </div>

                </div>

            @endforelse

        </div>

    </div>


    {{-- FOOTER --}}
    <footer>
        <div class="container">
            &copy; {{ date('Y') }} My E-Shop. All rights reserved.
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
