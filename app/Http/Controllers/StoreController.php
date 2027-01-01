<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'name', 'image']);

        $products = Product::where('is_active', true)
            ->whereIn('category_id', $categories->modelKeys())
            ->orderBy('id')
            ->get(['id', 'category_id', 'name', 'price', 'old_price', 'image', 'summary', 'specs']);

        return view('rt.store', compact('categories', 'products'));
    }
}
