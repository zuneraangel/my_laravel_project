
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/pages/admin-products-edit.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto page-inline-style-1">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">Edit Product</h3>
        </div>

        <div class="card-body">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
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

            {{-- EDIT PRODUCT FORM --}}
            <form action="{{ route('admin.products.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- PRODUCT NAME --}}
                <div class="mb-3">
                    <label class="form-label">Product Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $product->name) }}"
                           required>
                </div>

                {{-- PRODUCT PRICE --}}
                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="{{ old('price', $product->price) }}"
                           required>
                </div>

                {{-- PRODUCT DESCRIPTION --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- CURRENT IMAGE --}}
                <div class="mb-3">
                    <label class="form-label">Current Product Image</label>

                    @if($product->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="img-thumbnail page-inline-style-2">
                        </div>
                    @else
                        <p class="text-muted">No image uploaded for this product.</p>
                    @endif
                </div>

                {{-- NEW IMAGE --}}
                <div class="mb-4">
                    <label class="form-label">Upload New Image (Optional)</label>

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Leave empty to keep the current image.
                    </small>
                </div>

                {{-- BUTTONS --}}
                <button type="submit" class="btn btn-success">
                    Update Product
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
