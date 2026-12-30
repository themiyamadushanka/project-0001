<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class StoreController extends Controller
{
    /**
     * Load active categories and products from SQLite
     * and format them for the existing rt.store / rt.admin UI.
     */
    private function loadStoreData(): array
    {
        $categories = Category::where('is_active', true)
            ->orderBy('id')
            ->get();

        // Map database category_id -> list index (0, 1, 2, ...) used by the UI
        $categoryNames = [];
        $categoryIndexById = [];
        foreach ($categories as $index => $category) {
            $categoryNames[] = $category->name;
            $categoryIndexById[$category->id] = $index;
        }

        $products = Product::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function (Product $product) use ($categoryIndexById) {
                return [
                    $product->name,
                    $categoryIndexById[$product->category_id] ?? 0,
                    $product->price,
                    $product->old_price,
                    is_numeric($product->image) ? (int) $product->image : $product->image,
                    $product->summary,
                ];
            })
            ->values()
            ->all();

        return [
            'categories' => $categoryNames,
            'products' => $products,
        ];
    }

    // Storefront page: GET / and GET /store
    public function index()
    {
        return view('rt.store', $this->loadStoreData());
    }

    // Admin dashboard page: GET /admin (protected by auth + admin middleware)
    public function admin()
    {
        return view('rt.admin', $this->loadStoreData());
    }
}
