
<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard | E-Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    

    <link rel="stylesheet" href="{{ asset('css/pages/customer.css') }}">
</head>

<body>

    <div class="navbar">
        <h2>E-Shop</h2>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </div>

    <div class="container">

        <div class="card">
            <h2>Welcome, {{ $user->name }}! 👋</h2>
            <p>Welcome to your customer dashboard.</p>
            <p>Browse products, shop your favorites, and manage your orders.</p>

            <a href="{{ route('shop') }}" class="btn">Shop Now</a>
            <a href="{{ route('cart.view') }}" class="btn">My Cart</a>
            <a href="{{ route('orders.mine') }}" class="btn btn-primary">
    My Orders
</a>
        </div>

        <div class="card">
            <h3>My Account</h3>
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Account Type:</strong> Customer</p>
        </div>

    </div>

</body>
</html>
