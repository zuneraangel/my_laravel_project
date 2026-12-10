
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary mb-3">
    ← Back to Inventory
</a>

<div class="card shadow-sm border-0 p-4">
    <h3 class="mb-4">Add New Product</h3>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Product Name -->
        <label class="form-label">Product Name</label>
        <input
            type="text"
            name="name"
            placeholder="Enter product name"
            required
            class="form-control mb-3"
            value="{{ old('name') }}"
        >

        <!-- Category -->
        <label class="form-label">Product Category</label>
        <select name="category" class="form-select mb-3" required>
            <option value="">Select Category</option>
            <option value="Jewellery" {{ old('category') == 'Jewellery' ? 'selected' : '' }}>Jewellery</option>
            <option value="Fashion" {{ old('category') == 'Fashion' ? 'selected' : '' }}>Fashion</option>
            <option value="Beauty" {{ old('category') == 'Beauty' ? 'selected' : '' }}>Beauty</option>
            <option value="Accessories" {{ old('category') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
        </select>

        <!-- Price -->
        <label class="form-label">Product Price (Rs.)</label>
        <input
            type="number"
            step="0.01"
            name="price"
            placeholder="Enter price"
            required
            class="form-control mb-3"
            value="{{ old('price') }}"
        >

        <!-- Image -->
        <label class="form-label">Product Image</label>
        <input
            type="file"
            name="image"
            accept="image/*"
            class="form-control mb-3"
        >

        <!-- Description -->
        <label class="form-label">Product Description</label>
        <textarea
            name="description"
            placeholder="Enter product description"
            class="form-control mb-3"
            rows="4"
        >{{ old('description') }}</textarea>

        <button type="submit" class="btn btn-primary">
            Add Product
        </button>
    </form>
</div>
