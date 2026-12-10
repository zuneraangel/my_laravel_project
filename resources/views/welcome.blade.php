
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyStore | Discover Your Style</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    

    <link rel="stylesheet" href="{{ asset('css/pages/welcome.css') }}">
</head>

<body>

<!-- ANNOUNCEMENT -->
<div class="announcement">
    <i class="fa-solid fa-star me-2"></i>
    WELCOME TO MYSTORE — <span>DISCOVER SOMETHING SPECIAL</span>
</div>


<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg main-nav">
    <div class="container">

        <a class="navbar-brand brand" href="/">
            My<span>Store.</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">

            <ul class="navbar-nav mx-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#categories">Categories</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#featured">Featured</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

            </ul>

            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('login') }}" class="nav-action">
                    Login
                </a>

                <a href="{{ route('register') }}" class="nav-register">
                    Sign Up
                </a>
            </div>

        </div>
    </div>
</nav>


<!-- HERO -->
<section class="hero" id="home">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 animate-up">

                <span class="hero-label">
                    YOUR SHOPPING DESTINATION
                </span>

                <h1>
                    Find Your Next
                    <span>Favourite</span>
                    Thing.
                </h1>

                <p class="hero-description">
                    Explore a collection of products selected to make
                    your everyday shopping experience more enjoyable.
                    Great finds are just one click away.
                </p>

                <div class="mt-4">
                    <a href="{{ route('shop') }}" class="primary-btn">
                        Explore Collection
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>

                    <a href="#featured" class="secondary-btn">
                        Discover More
                    </a>
                </div>

                <div class="d-flex gap-4 mt-5 justify-content-lg-start justify-content-center">
                    <div>
                        <h4 class="fw-bold mb-0">Easy</h4>
                        <small class="text-secondary">Shopping</small>
                    </div>

                    <div>
                        <h4 class="fw-bold mb-0">Fresh</h4>
                        <small class="text-secondary">Collections</small>
                    </div>

                    <div>
                        <h4 class="fw-bold mb-0">Secure</h4>
                        <small class="text-secondary">Checkout</small>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="hero-visual">

                    <div class="hero-circle"></div>

                    <i class="fa-solid fa-bag-shopping hero-icon"></i>

                    <div class="floating-card floating-one">
                        <i class="fa-solid fa-heart text-danger me-2"></i>
                        Find What You Love
                    </div>

                    <div class="floating-card floating-two">
                        <i class="fa-solid fa-cart-shopping me-2 page-inline-style-1"
                          ></i>
                        Happy Shopping!
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


<!-- BENEFITS -->
<section class="benefits">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div>
                        <div class="benefit-title">Convenient Shopping</div>
                        <div class="benefit-text">Shop from anywhere, anytime</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="benefit-title">Secure Checkout</div>
                        <div class="benefit-text">A simple and secure ordering process</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="benefit-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <div class="benefit-title">Customer Support</div>
                        <div class="benefit-text">We're here to help with your orders</div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- CATEGORIES -->
<section class="section-space" id="categories">
    <div class="container">

        <div class="text-center mb-5 reveal">
            <span class="section-label">EXPLORE OUR STORE</span>
            <h2 class="section-heading mt-2">Shop By Collection</h2>
            <p class="section-subtitle">
                Discover something new for yourself.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-6 col-lg-3 reveal">
                <a href="{{ route('shop', ['category' => 'Jewellery']) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <h5>Jewellery</h5>
                    <p>Elegant everyday finds</p>
                </a>
            </div>

            <div class="col-6 col-lg-3 reveal">
               <a href="{{ route('shop', ['category' => 'Fashion']) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fa-solid fa-shirt"></i>
                    </div>
                    <h5>Fashion</h5>
                    <p>Explore your style</p>
                </a>
            </div>

            <div class="col-6 col-lg-3 reveal">
                <a href="{{ route('shop', ['category' => 'Beauty']) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fa-solid fa-spa"></i>
                    </div>
                    <h5>Beauty</h5>
                    <p>Everyday essentials</p>
                </a>
            </div>

            <div class="col-6 col-lg-3 reveal">
               <a href="{{ route('shop', ['category' => 'Accessories']) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fa-solid fa-gift"></i>
                    </div>
                    <h5>Accessories</h5>
                    <p>Little things you love</p>
                </a>
            </div>

        </div>

    </div>
</section>


<!-- FEATURED PRODUCTS -->
<section class="section-space bg-light" id="featured">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">

            <div class="reveal">
                <span class="section-label">OUR COLLECTION</span>
                <h2 class="section-heading mt-2">Featured Products</h2>
                <p class="section-subtitle mb-0">
                    Check out the latest additions to our store.
                </p>
            </div>

            <a href="{{ route('shop') }}"
               class="primary-btn mt-3">
                View All Products
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-12 col-sm-6 col-lg-3 reveal">

                    <div class="product-card">

                        <div class="image-wrapper">

                            @if($product->image)

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    class="product-image"
                                    alt="{{ $product->name }}"
                                >

                            @else

                                <div class="product-image d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-image fa-2x text-secondary"></i>
                                </div>

                            @endif

                            <span class="new-label">NEW ARRIVAL</span>

                        </div>

                        <div class="p-3">

                            <h5 class="product-name">
                                {{ $product->name }}
                            </h5>

                            <p class="product-description">
                                {{ \Illuminate\Support\Str::limit($product->description, 65) }}
                            </p>

                            <div class="product-price mb-3">
                                Rs. {{ number_format($product->price, 2) }}
                            </div>

                            <a href="{{ route('shop') }}"
                               class="product-button">
                                Explore Product
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-box-open fa-3x mb-3 page-inline-style-2"
                      ></i>

                    <h5>No Products Available</h5>

                    <p class="text-secondary">
                        New products will appear here when added to the store.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- PROMOTIONAL BANNER -->
<section class="py-5">
    <div class="container">

        <div class="promo">
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <span class="text-uppercase small fw-bold page-inline-style-3"
                         >
                        YOUR NEXT FAVOURITE FIND
                    </span>

                    <h2 class="mt-3">
                        A Better Shopping Experience Starts Here.
                    </h2>

                    <p class="mt-3">
                        Explore our store and discover products
                        that match your everyday needs.
                    </p>

                    <a href="{{ route('shop') }}"
                       class="shop-btn primary-btn mt-3 page-inline-style-4"
                      >
                        Start Shopping
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <i class="fa-solid fa-bag-shopping promo-icon"></i>
                </div>

            </div>
        </div>

    </div>
</section>


<!-- ABOUT -->
<section class="section-space" id="about">
    <div class="container">

        <div class="about-box reveal">

            <div class="row align-items-center g-4">

                <div class="col-lg-2 text-center">
                    <i class="fa-solid fa-store about-icon"></i>
                </div>

                <div class="col-lg-10">
                    <span class="section-label">ABOUT MYSTORE</span>

                    <h2 class="section-heading mt-2">
                        Shopping Made Simple.
                    </h2>

                    <p class="section-subtitle mt-3 mb-0 page-inline-style-5"
                      >
                        MyStore is an online shopping platform designed
                        to make discovering products and placing orders
                        easy and convenient. Browse our collection,
                        find your favourites and enjoy a smooth
                        shopping experience.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>


<!-- NEWSLETTER DESIGN -->
<section class="newsletter">
    <div class="container">

        <span class="section-label">STAY CONNECTED</span>

        <h2 class="mt-2">
            Don't Miss What's New
        </h2>

        <p class="mt-3 mb-4">
            Visit our shop to discover the latest products and collections.
        </p>

        <a href="{{ route('shop') }}" class="primary-btn">
            Explore Our Shop
            <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>

    </div>
</section>


<!-- FOOTER -->
<footer class="footer" id="contact">
    <div class="container">

        <div class="row g-5">

            <div class="col-lg-4">

                <a href="/" class="footer-brand">
                    MyStore.
                </a>

                <p class="footer-description mt-3">
                    Discover products you love and enjoy a
                    convenient online shopping experience.
                    Thank you for shopping with us.
                </p>

                <div class="social-links mt-4">
                    <a href="#contact" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a href="#contact" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#contact" aria-label="Twitter">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                </div>

            </div>


            <div class="col-6 col-lg-2">

                <h5>Quick Links</h5>

                <ul class="footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><a href="#categories">Categories</a></li>
                    <li><a href="#about">About Us</a></li>
                </ul>

            </div>


            <div class="col-6 col-lg-3">

                <h5>My Account</h5>

                <ul class="footer-links">
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Create Account</a></li>
                    <li><a href="{{ route('shop') }}">Browse Products</a></li>
                </ul>

            </div>


            <div class="col-lg-3">

                <h5>Shopping Information</h5>

                <ul class="footer-links">
                    <li>
                        <a href="{{ route('shop') }}">
                            Explore Products
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login') }}">
                            My Orders
                        </a>
                    </li>

                    <li>
                        <a href="#contact">
                            Contact Information
                        </a>
                    </li>
                </ul>

            </div>

        </div>


        <div class="copyright d-flex flex-wrap justify-content-between gap-2">

            <span>
                © {{ date('Y') }} MyStore. All Rights Reserved.
            </span>

            <span>
                Designed with <i class="fa-solid fa-heart text-danger"></i>
                for our customers.
            </span>

        </div>

    </div>
</footer>


<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SCROLL ANIMATIONS -->
<script>
    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.12
    });

    document.querySelectorAll('.reveal').forEach(element => {
        observer.observe(element);
    });
</script>

</body>
</html>
