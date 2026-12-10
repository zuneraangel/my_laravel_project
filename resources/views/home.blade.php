
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Product Management</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
</head>

<body class="bg-light p-4">

<div class="container">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ADD PRODUCT FORM --}}
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Product</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- PRODUCT NAME --}}
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>

                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                       


                 {{-- PRODUCT CATEGORY --}}
<div class="mb-3">
    <label class="form-label">Product Category</label>

    <select name="category" class="form-select" required>
        <option value="">Select Category</option>
        <option value="Jewellery">Jewellery</option>
        <option value="Fashion">Fashion</option>
        <option value="Beauty">Beauty</option>
        <option value="Accessories">Accessories</option>
    </select>

    @error('category')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

                {{-- PRODUCT PRICE --}}
                <div class="mb-3">
                    <label class="form-label">Price ($)</label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="price"
                           class="form-control"
                           value="{{ old('price') }}"
                           required>

                    @error('price')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DESCRIPTION --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                </div>

                {{-- IMAGE --}}
                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">

                    <div class="form-text">JPG, PNG or WEBP. Max 2MB.</div>

                    @error('image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Save Product
                </button>

            </form>

        </div>
    </div>


    {{-- PRODUCT INVENTORY --}}
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Current Inventory</h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th class="page-inline-style-1">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                {{-- IMAGE --}}
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             width="60"
                                             height="60"
                                             class="page-inline-style-2">
                                    @else
                                        <span class="text-muted small">No image</span>
                                    @endif
                                </td>

                                {{-- NAME --}}
                                <td>{{ $product->name }}</td>

                                {{-- PRICE --}}
                                <td>${{ number_format($product->price, 2) }}</td>

                                {{-- DESCRIPTION --}}
                                <td>{{ $product->description }}</td>

                                {{-- ACTIONS --}}
                                <td>

                                    {{-- EDIT BUTTON --}}
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    {{-- DELETE BUTTON --}}
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm mb-1">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No products found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
