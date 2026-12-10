
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    

    <link rel="stylesheet" href="{{ asset('css/pages/admin-customers-index.css') }}">
</head>

<body>

<div class="container main-container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">Customer Management</h2>
            <p class="text-muted mb-0">View customers and their order history.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-link">
            &larr; Back to Dashboard
        </a>
    </div>

    <div class="section-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">All Customers</h5>
            <span class="badge text-bg-primary">
                {{ count($customers) }} Customers
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Total Orders</th>
                        <th>Pending Orders</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)

                        <tr>
                            <td class="customer-name">
                                {{ $customer['name'] }}
                            </td>

                            <td>{{ $customer['phone'] }}</td>

                            <td>{{ $customer['email'] ?? 'N/A' }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $customer['total_orders'] }}
                                </span>
                            </td>

                            <td>
                                @if($customer['pending_count'] > 0)
                                    <span class="badge status-pending">
                                        {{ $customer['pending_count'] }} Pending
                                    </span>
                                @else
                                    <span class="badge status-delivered">
                                        No Pending Orders
                                    </span>
                                @endif
                            </td>
                        </tr>

                        @foreach($customer['orders'] as $order)

                            <tr class="order-row">

                                <td colspan="2" class="ps-4">
                                    <span class="text-muted">↳</span>
                                    <span class="order-number">
                                        {{ $order->order_number }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->created_at->format('M d, Y') }}
                                </td>

                                <td>
                                    ${{ number_format($order->total_amount, 2) }}
                                </td>

                                <td>
                                    <span class="badge status-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                No customers or orders found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
