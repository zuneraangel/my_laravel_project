<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // SHOW ADMIN PRODUCTS PAGE
    public function index()
    {
        $products = Product::all();

        return view('home', compact('products'));
    }

    // SHOW ADD PRODUCT FORM
    public function create()
    {
        return view('admin.products.create');
    }

    // SHOW EDIT PRODUCT FORM
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // SAVE A NEW PRODUCT
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Jewellery,Fashion,Beauty,Accessories',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    // UPDATE EXISTING PRODUCT
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Jewellery,Fashion,Beauty,Accessories',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->name = $request->name;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->description = $request->description;

        $product->save();

        return back()->with('success', 'Product updated successfully!');
    }

    // DELETE PRODUCT
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }

    // CUSTOMER SHOP WITH CATEGORY FILTER
    public function shop(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();

        $cartCount = collect(session('cart', []))->sum('quantity');

        return view('shop', compact('products', 'cartCount'));
    }

    // PUBLIC HOME PAGE
    public function publicHome()
    {
        $products = Product::latest()->get();

        return view('welcome', compact('products'));
    }
}
