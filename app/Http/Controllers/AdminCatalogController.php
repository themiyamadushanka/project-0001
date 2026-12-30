<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminCatalogController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Categories CRUD
    |--------------------------------------------------------------------------
    */

    public function categories()
    {
        $categories = Category::withCount('products')->orderBy('id')->get();

        return view('rt.admin.manage.categories', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:26', 'unique:categories,name'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        Category::create([
            'name' => trim($data['name']),
            'image' => $data['image'] ?? '0',
            'is_active' => true,
        ]);

        return back()->with('status', 'Category added to database.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:26', 'unique:categories,name,' . $category->id],
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update([
            'name' => trim($data['name']),
            'image' => $data['image'] ?? $category->image,
        ]);

        return back()->with('status', 'Category updated.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Move or delete products in this category first.']);
        }

        $category->delete();

        return back()->with('status', 'Category deleted.');
    }

    /*
    |--------------------------------------------------------------------------
    | Products CRUD
    |--------------------------------------------------------------------------
    */

    public function products(Request $request)
    {
        $categories = Category::orderBy('id')->get();

        $query = Product::with('category')->orderByDesc('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        return view('rt.admin.manage.products', [
            'products' => $query->get(),
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:90'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1'],
            'old_price' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:200'],
            'stock' => ['nullable', 'integer', 'min:0'],
        ]);

        Product::create([
            'name' => trim($data['name']),
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'old_price' => $data['old_price'] ?? 0,
            'image' => $data['image'] ?? '0',
            'summary' => trim($data['summary']),
            'overview' => trim($data['summary']),
            'specs' => [],
            'warranty_months' => 12,
            'stock' => $data['stock'] ?? 10,
            'is_active' => true,
        ]);

        return back()->with('status', 'Product added to database.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:90'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1'],
            'old_price' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:200'],
            'stock' => ['nullable', 'integer', 'min:0'],
        ]);

        $product->update([
            'name' => trim($data['name']),
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'old_price' => $data['old_price'] ?? 0,
            'image' => $data['image'] ?? $product->image,
            'summary' => trim($data['summary']),
            'stock' => $data['stock'] ?? $product->stock,
        ]);

        return back()->with('status', 'Product updated.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();

        return back()->with('status', 'Product deleted.');
    }
}
