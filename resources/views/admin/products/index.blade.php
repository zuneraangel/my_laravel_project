<a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">➕ Add New Product</a>

<table class="table">
    <thead>
        <tr><th>Image</th><th>Name</th><th>Price</th><th>Actions</th></tr>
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