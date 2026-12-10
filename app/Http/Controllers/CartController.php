<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Product;
use App\Models\Order;

class CartController extends Controller
{
    // ADD PRODUCT TO CART
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1'
        ]);

        $qty = $request->input('quantity', 1);
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'price'      => $product->price,
                'image'      => $product->image,
                'quantity'   => $qty,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', $product->name . ' added to cart.');
    }

    // VIEW CART PAGE
    public function view()
    {
        $cart = session('cart', []);

        $total = collect($cart)->sum(
            fn ($item) => $item['price'] * $item['quantity']
        );

        return view('cart', compact('cart', 'total'));
    }

    // UPDATE QUANTITY
    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Cart updated.');
    }

    // REMOVE ITEM
    public function remove($productId)
    {
        $cart = session('cart', []);

        unset($cart[$productId]);

        session(['cart' => $cart]);

        return back()->with('success', 'Item removed.');
    }

    // SHOW CHECKOUT FORM
    public function showCheckout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(
            fn ($item) => $item['price'] * $item['quantity']
        );

        return view('checkout', compact('cart', 'total'));
    }

    // PLACE ORDER AND DEDUCT STOCK
    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'nullable|email|max:255',
            'customer_address' => 'required|string',
            'notes'            => 'nullable|string',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')
                ->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($request, $cart) {

            $total = 0;
            $items = [];

            foreach ($cart as $item) {

                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'A selected product was not found.'
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Invalid product quantity.'
                    ]);
                }

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => $product->name .
                            ' has only ' . $product->stock .
                            ' items available.'
                    ]);
                }

                $subtotal = $product->price * $quantity;
                $total += $subtotal;

                $items[] = [
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_image' => $product->image,
                    'price'         => $product->price,
                    'quantity'      => $quantity,
                    'subtotal'      => $subtotal,
                ];

                // DEDUCT STOCK
                $product->decrement('stock', $quantity);
            }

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

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        // CLEAR CART AFTER SUCCESSFUL ORDER
        session()->forget('cart');

        return redirect()->route(
            'checkout.success',
            $order->order_number
        )->with('success', 'Order placed successfully!');
    }

    // ORDER CONFIRMATION PAGE
    public function orderSuccess($orderNumber)
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('order-success', compact('order'));
    }
}