
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Management | E-Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pages/admin-orders-index.css') }}">

    <style>
        .customer-card {
            border: 1px solid #eeeaf8;
            border-radius: 13px;
            overflow: hidden;
            margin-bottom: 20px;
            background: #fff;
        }

        .customer-header {
            background: #f8f7fc;
            padding: 17px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .customer-name {
            font-size: 15px;
            font-weight: 700;
            color: #292641;
            margin: 0;
        }

        .customer-phone {
            font-size: 12px;
            color: #858398;
            margin-top: 5px;
        }

        .customer-order-count {
            background: #eee9ff;
            color: #7657e8;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .customer-orders-table {
            width: 100%;
            min-width: 650px;
            margin: 0;
        }

        .customer-orders-table th {
            background: #fff;
            color: #858398;
            font-size: 11px;
            text-transform: uppercase;
            padding: 14px 16px;
            border-bottom: 1px solid #eeeaf8;
        }

        .customer-orders-table td {
            padding: 15px 16px;
            font-size: 13px;
            vertical-align: middle;
            border-bottom: 1px solid #f1eff6;
        }

        .customer-orders-table tr:last-child td {
            border-bottom: none;
        }

        .order-number {
            color: #7657e8;
            font-weight: 700;
        }

        .status-select {
            min-width: 125px;
            border-radius: 8px;
            font-size: 12px;
        }

        .total-amount {
            font-weight: 700;
            color: #292641;
            white-space: nowrap;
        }

        .customer-summary {
            color: #858398;
            font-size: 12px;
        }

        @media(max-width: 576px) {
            .customer-header {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container main-container">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">Order Management</h2>
            <p class="text-muted mb-0">View and manage all customer orders.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-link">
            &larr; Back to Dashboard
        </a>
    </div>


    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <!-- GROUPED CUSTOMER ORDERS -->
    <div class="section-card p-3 p-md-4">

        @php
            $customerGroups = $orders->groupBy('customer_phone');
        @endphp

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h5 class="fw-semibold mb-1">Customer Orders</h5>
                <p class="customer-summary mb-0">
                    Orders grouped by customer phone number
                </p>
            </div>

            <div class="d-flex gap-2">
                <span class="badge text-bg-primary">
                    {{ $customerGroups->count() }} Customers
                </span>

                <span class="badge text-bg-secondary">
                    {{ $orders->count() }} Orders
                </span>
            </div>

        </div>


        @forelse($customerGroups as $phone => $customerOrders)

            @php
    $customer = $customerOrders->first();

    $totalSpent = $customerOrders
        ->where('status', '!=', 'cancelled')
        ->sum('total_amount');
@endphp

            <div class="customer-card">

                <!-- CUSTOMER INFORMATION (ONCE) -->
                <div class="customer-header">

                    <div>
                        <h6 class="customer-name">
                            <i class="fa-solid fa-user me-2" style="color:#7657e8;"></i>
                            {{ $customer->customer_name }}
                        </h6>

                        <div class="customer-phone">
                            <i class="fa-solid fa-phone me-1"></i>
                            {{ $customer->customer_phone }}
                        </div>
                    </div>

                   <div class="d-flex align-items-center gap-3 flex-wrap">

    <div class="text-end">
        <div class="customer-summary">Total Spent</div>
        <strong style="color:#7657e8; font-size:15px;">
            Rs. {{ number_format($totalSpent, 0) }}
        </strong>
    </div>

    <span class="customer-order-count">
        {{ $customerOrders->count() }}
        {{ $customerOrders->count() == 1 ? 'Order' : 'Orders' }}
    </span>

</div>

                </div>


                <!-- ALL ORDERS OF THIS CUSTOMER -->
                <div class="table-responsive">

                    <table class="table customer-orders-table">

                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Total Amount</th>
                                <th>Order Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($customerOrders as $order)

                                <tr>

                                    <td class="order-number">
                                        {{ $order->order_number }}
                                    </td>

                                    <td class="total-amount">
                                        Rs. {{ number_format($order->total_amount, 0) }}
                                    </td>

                                    <td>
                                        <form
                                            action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="status"
                                                class="form-select form-select-sm status-select"
                                                onchange="this.form.submit()"
                                            >
                                                <option value="pending" @selected($order->status == 'pending')>
                                                    Pending
                                                </option>

                                                <option value="processing" @selected($order->status == 'processing')>
                                                    Processing
                                                </option>

                                                <option value="shipped" @selected($order->status == 'shipped')>
                                                    Shipped
                                                </option>

                                                <option value="delivered" @selected($order->status == 'delivered')>
                                                    Delivered
                                                </option>

                                                <option value="cancelled" @selected($order->status == 'cancelled')>
                                                    Cancelled
                                                </option>
                                            </select>
                                        </form>
                                    </td>

                                    <td class="text-muted">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @empty

            <div class="text-center text-muted py-5">
                <i class="fa-solid fa-box-open fa-2x mb-3"></i>
                <p class="mb-0">No orders found.</p>
            </div>

        @endforelse

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
