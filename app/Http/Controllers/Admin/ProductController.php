<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer'],
        ]);

        $categories = Category::orderBy('id')->get();

        $query = Product::with('category')->orderByDesc('id');

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $categoryId = $request->query('category_id');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return view('rt.admin.manage.products', [
            'products' => $query->get(),
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Product::create([
            ...$data,
            'old_price' => $data['old_price'] ?? 0,
            'image' => $data['image'] ?? '0',
            'overview' => $data['summary'],
            'specs' => [],
            'stock' => $data['stock'] ?? 10,
        ]);

        return back()->with('status', 'Product added to database.');
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        $product->update([
            ...$data,
            'old_price' => $data['old_price'] ?? 0,
            'image' => $data['image'] ?? $product->image,
            'stock' => $data['stock'] ?? $product->stock,
        ]);

        return back()->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('status', 'Product deleted.');
    }
}
