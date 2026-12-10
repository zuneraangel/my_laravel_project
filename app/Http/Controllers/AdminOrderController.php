<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
           'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated.');
    }

    public function customers()
    {
        $orders = Order::latest()->get();

        $customers = $orders->groupBy('customer_phone')->map(function ($group) {
            $first = $group->first();
            return [
                'name'          => $first->customer_name,
                'phone'         => $first->customer_phone,
                'email'         => $first->customer_email,
                'total_orders'  => $group->count(),
                'pending_count' => $group->where('status', 'pending')->count(),
                'orders'        => $group,
            ];
        });

        return view('admin.customers.index', compact('customers'));
    }
}