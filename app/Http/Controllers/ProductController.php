<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('products.index', ['items' => $products, 'categories' => $categories]);
    }

    public function store(Request $request) {
         
        $price = str_replace(',', '', $request->price123);

        Product::create([
            'name' => $request->name123,
            'price' => $price,
            'category_id' => $request->category_id,
        ]);

        return redirect('/products');
    }

    public function edit($id) {
        $product = Product::find($id);
        $categories = Category::all();
        return view('products.edit', ['item' => $product, 'categories' => $categories]);
    }
    
    public function update(Request $request, $id) {
        $product = Product::findOrFail($id);
        $price = str_replace(',', '', $request->price123);

        $product->update([
            'name' => $request->name123,
            'price' => $price,
            'category_id' => $request->category_id,
        ]);

        return redirect('/products');
    }

    public function updateCategory(Request $request, $id) {
        $product = Product::findOrFail($id);
        $product->update(['category_id' => $request->category_id]);
        return redirect('/products');
    }

    public function storeCategory(Request $request) {
        Category::create([
            'name' => $request->category_name,
        ]);
        return redirect('/products');
    }

    public function destroy($id) {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/products');
    }


}
