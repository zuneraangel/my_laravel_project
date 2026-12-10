
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | E-Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">

    <style>
        /* Dashboard additions */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            min-width: 0;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .dashboard-panels {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 22px;
            margin-bottom: 28px;
        }

        .dashboard-panel {
            background: #fff;
            border: 1px solid #eeeaf8;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 5px 20px rgba(30, 20, 70, 0.04);
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        .panel-heading h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #191b2e;
        }

        .panel-subtitle {
            font-size: 12px;
            color: #9292a5;
            margin-top: 5px;
        }

        .chart-container {
            position: relative;
            height: 290px;
            width: 100%;
        }

        .status-list {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .status-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #55566b;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-count {
            font-size: 14px;
            font-weight: 700;
            color: #191b2e;
        }

        .recent-orders {
            margin-bottom: 28px;
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .recent-table th {
            background: #f8f7fc;
            color: #77778c;
            font-size: 11px;
            font-weight: 700;
            padding: 14px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .recent-table td {
            padding: 15px 14px;
            border-bottom: 1px solid #f0eef5;
            font-size: 13px;
            color: #55566b;
            white-space: nowrap;
        }

        .recent-table tr:last-child td {
            border-bottom: none;
        }

        .order-number {
            color: #7657e8;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .badge-pending {
            background: #fff4d9;
            color: #a66b00;
        }

        .badge-processing {
            background: #eeeaff;
            color: #7657e8;
        }

        .badge-shipped {
            background: #e5f2ff;
            color: #2475bd;
        }

        .badge-delivered {
            background: #e4f8ed;
            color: #23834e;
        }

        .badge-cancelled {
            background: #ffe9e9;
            color: #cf4444;
        }

        .view-all-link {
            color: #7657e8;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .empty-orders {
            text-align: center;
            padding: 30px;
            color: #9292a5;
            font-size: 13px;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-panels {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-panel {
                padding: 16px;
            }

            .chart-container {
                height: 240px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            E-Shop<span>.</span>
        </div>

        <div class="brand-subtitle">
            ADMINISTRATION PANEL
        </div>

        <div class="menu-title">MAIN MENU</div>

        <nav>
            <a href="{{ route('dashboard') }}" class="nav-link active">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}" class="nav-link">
                <i class="fa-solid fa-box"></i> Manage Products
            </a>

            <a href="{{ route('admin.inventory.index') }}" class="nav-link">
                <i class="fa-solid fa-warehouse"></i> Inventory
            </a>

            <a href="{{ route('shop') }}" target="_blank" class="nav-link">
                <i class="fa-solid fa-store"></i> View Live Shop
            </a>

            <a href="{{ route('admin.orders.index') }}" class="nav-link">
                <i class="fa-solid fa-cart-shopping"></i> View Orders
            </a>

            <a href="{{ route('admin.customers.index') }}" class="nav-link">
                <i class="fa-solid fa-users"></i> Customer History
            </a>

            <a href="/admin/settings" class="nav-link">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </nav>

        <div class="sidebar-bottom">
            <strong><i class="fa-solid fa-shield-halved me-2"></i>Admin Access</strong>
            <p class="mt-2">Manage your store in one place.</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="welcome">
                <h5>Welcome back, {{ $user->name ?? 'Admin' }} 👋</h5>
                <p>Here's what's happening with your store today.</p>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="admin-avatar">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket me-1"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>


        <!-- PAGE HEADING -->
        <div class="page-heading">
            <h2>Dashboard Overview</h2>
            <p>Monitor your store performance and manage your business.</p>
        </div>


        <!-- STATISTICS CARDS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">TOTAL SALES</span>
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>

                <div class="stat-number">
                    Rs. {{ number_format($totalSales ?? 0, 0) }}
                </div>

                <div class="stat-description">
                    Sales from all non-cancelled orders
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">TOTAL ORDERS</span>
                    <div class="stat-icon green">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalOrders ?? 0 }}</div>

                <div class="stat-description">
                    All orders placed in your store
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">TOTAL CUSTOMERS</span>
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $userCount ?? 0 }}</div>

                <div class="stat-description">
                    Registered customers
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">TOTAL PRODUCTS</span>
                    <div class="stat-icon green">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalProducts ?? 0 }}</div>

                <div class="stat-description">
                    Products available in your store
                </div>
            </div>

        </div>


        <!-- SALES CHART AND ORDER STATUS -->
        <div class="dashboard-panels">

            <!-- SALES CHART -->
            <section class="dashboard-panel">

                <div class="panel-heading">
                    <div>
                        <h5>Monthly Sales</h5>
                        <div class="panel-subtitle">
                            Sales performance over the last 6 months
                        </div>
                    </div>

                    <i class="fa-solid fa-chart-line" style="color:#7657e8;"></i>
                </div>

                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>

            </section>


            <!-- ORDER STATUS -->
            <section class="dashboard-panel">

                <div class="panel-heading">
                    <div>
                        <h5>Order Status</h5>
                        <div class="panel-subtitle">
                            Overview of all your orders
                        </div>
                    </div>

                    <i class="fa-solid fa-chart-pie" style="color:#7657e8;"></i>
                </div>

                <div class="status-list">

                    <div class="status-row">
                        <div class="status-info">
                            <span class="status-dot" style="background:#f0ad36;"></span>
                            Pending
                        </div>
                        <span class="status-count">{{ $orderStats['pending'] ?? 0 }}</span>
                    </div>

                    <div class="status-row">
                        <div class="status-info">
                            <span class="status-dot" style="background:#7657e8;"></span>
                            Processing
                        </div>
                        <span class="status-count">{{ $orderStats['processing'] ?? 0 }}</span>
                    </div>

                    <div class="status-row">
                        <div class="status-info">
                            <span class="status-dot" style="background:#3995db;"></span>
                            Shipped
                        </div>
                        <span class="status-count">{{ $orderStats['shipped'] ?? 0 }}</span>
                    </div>

                    <div class="status-row">
                        <div class="status-info">
                            <span class="status-dot" style="background:#35a66a;"></span>
                            Delivered
                        </div>
                        <span class="status-count">{{ $orderStats['delivered'] ?? 0 }}</span>
                    </div>

                    <div class="status-row">
                        <div class="status-info">
                            <span class="status-dot" style="background:#e45b5b;"></span>
                            Cancelled
                        </div>
                        <span class="status-count">{{ $orderStats['cancelled'] ?? 0 }}</span>
                    </div>

                    <hr style="border-color:#eeeaf8;">

                    <div class="status-row">
                        <strong style="font-size:13px;color:#191b2e;">Total Orders</strong>
                        <strong class="status-count">{{ $totalOrders ?? 0 }}</strong>
                    </div>

                </div>

            </section>

        </div>


        <!-- RECENT ORDERS -->
        <section class="dashboard-panel recent-orders">

            <div class="panel-heading">
                <div>
                    <h5>Recent Orders</h5>
                    <div class="panel-subtitle">
                        Latest 5 orders from your customers
                    </div>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="view-all-link">
                    View All <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">

                <table class="recent-table">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentOrders as $order)

                            <tr>
                                <td class="order-number">
                                    {{ $order->order_number }}
                                </td>

                                <td>
                                    {{ $order->customer_name }}
                                </td>

                                <td>
                                    {{ $order->created_at->format('d M Y') }}
                                </td>

                                <td class="fw-bold">
                                    Rs. {{ number_format($order->total_amount, 0) }}
                                </td>

                                <td>
                                    <span class="status-badge badge-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-orders">
                                    No orders found yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>


        <!-- QUICK ACTIONS -->
        <section class="quick-section">

            <h5 class="section-title">Quick Actions</h5>

            <div class="quick-grid">

                <a href="{{ route('admin.products.index') }}" class="quick-card">
                    <div class="quick-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h6>Manage Products</h6>
                    <p>Add, edit and remove products</p>
                </a>

                <a href="{{ route('shop') }}" target="_blank" class="quick-card">
                    <div class="quick-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <h6>Visit Your Shop</h6>
                    <p>See your customer storefront</p>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="quick-card">
                    <div class="quick-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h6>Manage Orders</h6>
                    <p>View and update customer orders</p>
                </a>

                <a href="{{ route('admin.customers.index') }}" class="quick-card">
                    <div class="quick-icon">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <h6>Customers</h6>
                    <p>View customer history</p>
                </a>

                <a href="/admin/settings" class="quick-card">
                    <div class="quick-icon">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <h6>Store Settings</h6>
                    <p>Manage store preferences</p>
                </a>

            </div>

        </section>


        <footer class="footer">
            © {{ date('Y') }} E-Shop Admin Panel. All rights reserved.
        </footer>

    </main>

</div>


<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const salesLabels = @json($salesLabels ?? []);
    const salesData = @json($salesData ?? []);

    const chartCanvas = document.getElementById('salesChart');

    new Chart(chartCanvas, {
        type: 'line',

        data: {
            labels: salesLabels,

            datasets: [{
                label: 'Monthly Sales (Rs.)',
                data: salesData,

                borderColor: '#7657e8',
                backgroundColor: 'rgba(118, 87, 232, 0.12)',

                fill: true,
                tension: 0.4,
                borderWidth: 3,

                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#7657e8'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' Rs. ' + Number(context.raw).toLocaleString('en-PK');
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rs. ' + Number(value).toLocaleString('en-PK');
                        }
                    },

                    grid: {
                        color: '#f0eef5'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

</body>
</html>
