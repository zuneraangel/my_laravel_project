<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    // SHOW THE ORDER PAGE
    public function create()
    {
        $products = Product::all();

        return view('order', compact('products'));
    }


    // PLACE THE ORDER AND UPDATE INVENTORY
    public function store(Request $request)
    {
        // 1. Validate customer details
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'nullable|email|max:255',
            'customer_address' => 'required|string',
            'notes'            => 'nullable|string',
            'products'         => 'required|array',
            'products.*'       => 'required|integer|min:0',
        ]);

        // 2. Select products with quantity greater than zero
        $selected = collect($request->products)
            ->filter(fn ($qty) => (int) $qty > 0);

        if ($selected->isEmpty()) {
            return back()
                ->withErrors([
                    'products' => 'Please select at least one product.'
                ])
                ->withInput();
        }

        // 3. Create order and update stock in one transaction
        $order = DB::transaction(function () use ($request, $selected) {

            $total = 0;
            $items = [];

            foreach ($selected as $productId => $qty) {

                // Lock product row
                $product = Product::whereKey($productId)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'products' => 'One of the selected products was not found.'
                    ]);
                }

                $quantity = (int) $qty;

                // Check available stock
                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'products' => $product->name .
                        ' has only ' . $product->stock . ' items available.'
                    ]);
                }

                // Calculate subtotal
                $subtotal = $product->price * $quantity;

                $total += $subtotal;

                // Prepare order item
                $items[] = [
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_image' => $product->image ?? null,
                    'price'         => $product->price,
                    'quantity'      => $quantity,
                    'subtotal'      => $subtotal,
                ];

                // Decrease stock
                $product->decrement('stock', $quantity);
            }

            // 4. Create order
            $order = Order::create([
                'user_id'          => auth()->id(),
                'order_number'     => Order::generateOrderNumber(),
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'customer_email'   => $request->customer_email,
                'customer_address' => $request->customer_address,
                'notes'            => $request->notes,
                'total_amount'     => $total,
                'status'           => 'pending',
            ]);

            // 5. Save order items
            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        // 6. Redirect to confirmation page
        return redirect()
            ->route('order.success', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }


    // ORDER CONFIRMATION PAGE
    public function success($orderNumber)
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('order-success', compact('order'));
    }


    // CUSTOMER ORDER HISTORY
    public function myOrders()
    {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('admin.customers.orders', compact('orders'));
    }
}