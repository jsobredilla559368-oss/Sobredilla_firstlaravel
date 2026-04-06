<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>
        
        <form action="{{ url('/products/' . $item->id) }}" method="POST" class="product-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name123" value="{{ $item->name }}" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="text" id="price" name="price123" value="{{ $item->price }}" inputmode="decimal" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Product</button>
        </form>
        
        <div class="back-link">
            <a href="/products" class="btn btn-secondary">Back to Products</a>
        </div>
    </div>
</body>
</html>