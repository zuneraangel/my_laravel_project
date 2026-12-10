<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
    @csrf
    <input type="text" name="name" placeholder="Product Name" required class="form-control mb-2">
    <input type="number" step="0.01" name="price" placeholder="Price" required class="form-control mb-2">
    <input type="file" name="image" required class="form-control mb-2">
    <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>
    <button type="submit" class="btn btn-primary">Add Product</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Image</th><th>Name</th><th>Price</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td><img src="{{ asset('storage/' . $product->image) }}" width="50"></td>
            <td>{{ $product->name }}</td>
            <td>${{ $product->price }}</td>
            <td>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>