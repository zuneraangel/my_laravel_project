
<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\InventoryController;


// ================= AUTHENTICATION =================

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('login');
})->name('login');


Route::post('/login', function (Request $request) {

    $request->merge([
        'email' => strtolower(trim($request->email))
    ]);

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        session(['user_email' => Auth::user()->email]);

        return redirect()->route('dashboard')
            ->with('success', 'Login successful!');
    }

    return back()
        ->withErrors(['email' => 'Invalid email or password.'])
        ->onlyInput('email');

})->name('login.submit');


Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->with('success', 'You have logged out successfully!');

})->name('logout');


Route::get('/register', function () {
    return view('reg');
})->name('register');


Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'email' => strtolower(trim($request->email)),
        'password' => Hash::make($request->password),
        'role' => 'customer',
    ]);

    return redirect('/login')
        ->with('success', 'Account created! Please login.');

})->name('register.submit');



Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role === 'admin') {

        $userCount = User::where('role', 'customer')->count();

        $totalProducts = \App\Models\Product::count();

        $totalOrders = \App\Models\Order::count();

        // All sales except cancelled orders
        $totalSales = \App\Models\Order::where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $activeOrders = \App\Models\Order::whereIn('status', [
            'pending', 'processing', 'shipped'
        ])->count();

        $orderStats = [
            'pending' => \App\Models\Order::where('status', 'pending')->count(),
            'processing' => \App\Models\Order::where('status', 'processing')->count(),
            'shipped' => \App\Models\Order::where('status', 'shipped')->count(),
            'delivered' => \App\Models\Order::where('status', 'delivered')->count(),
            'cancelled' => \App\Models\Order::where('status', 'cancelled')->count(),
        ];

        $recentOrders = \App\Models\Order::latest()->take(5)->get();

        $salesLabels = [];
        $salesData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);

            $salesLabels[] = $month->format('M');

            $salesData[] = \App\Models\Order::where('status', '!=', 'cancelled')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
        }

        return view('dashboard', compact(
            'user',
            'userCount',
            'totalProducts',
            'totalOrders',
            'totalSales',
            'activeOrders',
            'orderStats',
            'recentOrders',
            'salesLabels',
            'salesData'
        ));
    }

    return view('customer', compact('user'));

})->middleware('auth')->name('dashboard');


// ================= PUBLIC HOME PAGE =================

Route::get('/', [ProductController::class, 'publicHome'])
    ->name('public.home');


// ================= PUBLIC SHOP =================

Route::get('/shop', [ProductController::class, 'shop'])
    ->name('shop');


// ================= ADMIN ROUTES =================

Route::middleware(['auth', 'admin'])->group(function () {

    // PRODUCTS

    Route::get('/home', [ProductController::class, 'index'])
        ->name('home');

    Route::get('/admin/products', [ProductController::class, 'index'])
        ->name('admin.products.index');

    Route::get('/admin/products/create', [ProductController::class, 'create'])
        ->name('admin.products.create');

    Route::post('/admin/products', [ProductController::class, 'store'])
        ->name('admin.products.store');

    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('admin.products.edit');

    Route::put('/admin/products/{product}', [ProductController::class, 'update'])
        ->name('admin.products.update');

    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');


    // ADMIN ORDERS

    Route::get('/admin/orders', [AdminOrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::patch('/admin/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');


    // ADMIN CUSTOMERS

    Route::get('/admin/customers', [AdminOrderController::class, 'customers'])
        ->name('admin.customers.index');


    // ADMIN INVENTORY

    Route::get('/admin/inventory', [InventoryController::class, 'index'])
        ->name('admin.inventory.index');

    Route::post('/admin/inventory/{product}/add-stock', [InventoryController::class, 'addStock'])
        ->name('admin.inventory.addStock');

});


// ================= CUSTOMER CART, CHECKOUT & ORDERS =================

Route::middleware('auth')->group(function () {

    // CUSTOMER ORDER HISTORY

    Route::get('/my-orders', [OrderController::class, 'myOrders'])
        ->name('orders.mine');


    // CART

    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'view'])
        ->name('cart.view');

    Route::put('/cart/update/{productId}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])
        ->name('cart.remove');


    // CHECKOUT

    Route::get('/checkout', [CartController::class, 'showCheckout'])
        ->name('checkout.show');

    Route::post('/checkout', [CartController::class, 'placeOrder'])
        ->name('checkout.store');


    // ORDER SUCCESS

    Route::get('/order/success/{orderNumber}', [CartController::class, 'orderSuccess'])
        ->name('checkout.success');


    // ALTERNATE ORDER CONTROLLER ROUTES

    Route::get('/order', [OrderController::class, 'create'])
        ->name('order.create');

    Route::post('/order', [OrderController::class, 'store'])
        ->name('order.store');

});
