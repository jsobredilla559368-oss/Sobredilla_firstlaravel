<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
  <h1>Products Management</h1>

  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
    <!-- Add Product Form -->
    <div>
      <h2 style="margin-top: 0; font-size: 1.2rem;">Add New Product</h2>
      <form action="{{ url('/products') }}" method="POST" class="product-form">
        @csrf
        
        <div class="form-group">
          <label for="name">Product Name:</label>
          <input type="text" id="name" name="name123" placeholder="Enter product name..." required>
        </div>
        
        <div class="form-group">
          <label for="price">Price:</label>
          <input type="text" id="price" name="price123" placeholder="Enter price..." inputmode="decimal" required>
        </div>
        
        <div class="form-group">
          <label for="category">Category:</label>
          <select id="category" name="category_id">
            <option value="">No Category</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Add Product</button>
      </form>
    </div>

    <!-- Add Category Form -->
    <div>
      <h2 style="margin-top: 0; font-size: 1.2rem;">Add New Category</h2>
      <form action="{{ url('/products/categories') }}" method="POST" class="product-form">
        @csrf
        
        <div class="form-group">
          <label for="category_name">Category Name:</label>
          <input type="text" id="category_name" name="category_name" placeholder="Enter category name..." required>
        </div>
        
        <button type="submit" class="btn btn-primary">Add Category</button>
      </form>
    </div>
  </div>

  <h2>Products List</h2>
  <div class="table-responsive">
    <table class="product-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Category</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
        <tr>
          <td>{{ $item->id }}</td>
          <td style="font-weight: 500;">{{ $item->name }}</td>
          <td>{{ is_numeric($item->price) ? '₱' . number_format((float)$item->price, 2) : $item->price }}</td>
          <td>{{ $item->category ? $item->category->name : 'No Category' }}</td>
          <td class="action-buttons">
            <a href="/products/{{ $item->id }}/edit" class="btn btn-edit">Edit</a>
            <form action="/products/{{ $item->id }}" method="POST" style="margin: 0;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-delete">Delete</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
    </table>
  </div>
</div>

</body>
</html>