<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class InventoryController extends Controller
{
    /// SHOW INVENTORY PAGE
    public function index()
    {
        $products = Product::latest()->get();

        $totalProducts = Product::count();

        $totalStock = Product::sum('stock');

        $lowStock = Product::whereColumn(
            'stock',
            '<=',
            'low_stock_limit'
        )->count();

        return view('admin.inventory.index', compact(
            'products',
            'totalProducts',
            'totalStock',
            'lowStock'
        ));
    }

    // ADD STOCK
    public function addStock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product->increment('stock', $request->quantity);

        return back()->with('success', 'Stock added successfully!');
    }
}
