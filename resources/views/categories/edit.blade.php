<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit Category</h1>
        
        <form action="{{ url('/categories/' . $item->id) }}" method="POST" class="product-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Category Name:</label>
                <input type="text" id="name" name="name123" value="{{ $item->name }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Category</button>
        </form>
        
        <div class="back-link">
            <a href="/categories" class="btn btn-secondary">Back to Categories</a>
        </div>
    </div>
</body>
</html>
