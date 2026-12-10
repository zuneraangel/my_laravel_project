
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

     <link rel="icon" type="image/x-icon"
      href="{{ asset('favicon.ico') }}">
    <style>
        :root {
            --primary: #7657e8;
            --light: #f0edff;
            --dark: #191b2e;
            --bg: #f6f7fb;
            --muted: #8b8da3;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            color: #25263a;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: var(--dark);
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            margin: 0 10px 42px;
        }

        .brand span { color: #a995ff; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #b9bad0;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--primary);
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .muted { color: var(--muted); font-size: 13px; }

        .stat-card, .content-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #eeedf5;
            box-shadow: 0 5px 20px rgba(30,25,70,.035);
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--light);
            color: var(--primary);
            font-size: 19px;
        }

        .stat-card h3 {
            font-size: 23px;
            font-weight: 800;
            margin: 3px 0 0;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .content-card { margin-top: 25px; }

        .section-title {
            font-size: 17px;
            font-weight: 800;
        }

        .table { vertical-align: middle; }

        .table thead th {
            background: #faf9ff;
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .table tbody td {
            padding: 15px;
            font-size: 13px;
        }

        .product-img {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            object-fit: cover;
            background: #f1effa;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .in-stock { background: #e7f8ef; color: #16834c; }
        .low-stock { background: #fff2d9; color: #b47712; }
        .out-stock { background: #ffe8e8; color: #d33c3c; }

        .btn-purple {
            background: var(--primary);
            color: white;
            border: 0;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-purple:hover { background: #6242d0; color: white; }

        .form-control {
            font-size: 13px;
            border-radius: 9px;
            padding: 10px;
        }

        @media(max-width: 900px) {
            .sidebar { width: 75px; padding: 25px 10px; }
            .brand { font-size: 0; margin: 0 0 35px; }
            .brand span { font-size: 20px; }
            .nav-link { justify-content: center; font-size: 0; }
            .nav-link i { font-size: 17px; }
            .main { margin-left: 75px; padding: 20px; }
        }

        @media(max-width: 600px) {
            .main { padding: 15px; }
            .topbar { align-items: flex-start; gap: 10px; }
            .topbar h2 { font-size: 20px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">LAVENDER<span>.</span></div>

    <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fa-solid fa-chart-pie"></i> Dashboard
    </a>

    <a href="{{ route('admin.products.index') }}" class="nav-link">
        <i class="fa-solid fa-box"></i> Manage Products
    </a>

    <a href="{{ route('admin.inventory.index') }}" class="nav-link active">
        <i class="fa-solid fa-warehouse"></i> Inventory
    </a>

    <a href="{{ route('shop') }}" class="nav-link">
        <i class="fa-solid fa-store"></i> View Live Shop
    </a>

    <a href="{{ route('admin.orders.index') }}" class="nav-link">
        <i class="fa-solid fa-cart-shopping"></i> View Orders
    </a>

    <a href="{{ route('admin.customers.index') }}" class="nav-link">
        <i class="fa-solid fa-users"></i> Customer History
    </a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h2>Inventory Management</h2>
            <p class="muted mt-2">Monitor and manage your product stock.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div>
                    <p>Total Products</p>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-cubes"></i></div>
                <div>
                    <p>Available Stock</p>
                    <h3>{{ number_format($totalStock) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <p>Low Stock Products</p>
                    <h3>{{ $lowStock }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h5 class="section-title mb-1">Product Inventory</h5>
                <p class="muted mb-0">Current stock levels for all products</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Available Stock</th>
                        <th>Status</th>
                        <th>Add Stock</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($product->image)
                                        <img class="product-img"
                                             src="{{ asset('storage/'.$product->image) }}"
                                             alt="{{ $product->name }}">
                                    @else
                                        <div class="product-img d-grid place-items-center">
                                            <i class="fa-solid fa-box text-secondary"></i>
                                        </div>
                                    @endif

                                    <strong>{{ $product->name }}</strong>
                                </div>
                            </td>

                            <td>Rs. {{ number_format($product->price, 2) }}</td>

                            <td><strong>{{ $product->stock }}</strong></td>

                            <td>
                                @if($product->stock == 0)
                                    <span class="status out-stock">Out of Stock</span>
                                @elseif($product->stock <= $product->low_stock_limit)
                                    <span class="status low-stock">Low Stock</span>
                                @else
                                    <span class="status in-stock">In Stock</span>
                                @endif
                            </td>

                            <td>
                                <form action="{{ route('admin.inventory.addStock', $product->id) }}"
                                      method="POST"
                                      class="d-flex gap-2">
                                    @csrf
                                    <input type="number"
                                           name="quantity"
                                           min="1"
                                           placeholder="Qty"
                                           class="form-control"
                                           style="width:85px"
                                           required>

                                    <button type="submit" class="btn-purple">
                                        <i class="fa-solid fa-plus"></i> Add
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 muted">
                                No products found. Add products first.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</main>

</body>
</html>
