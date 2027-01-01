<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach (File::json(resource_path('rt/categories.json')) as $index => $name) {
            $categories[$name] = Category::firstOrCreate(['name' => $name], [
                'image' => (string) $index,
            ]);
        }

        foreach (File::json(resource_path('rt/products.json')) as $row) {
            $category = $categories[$row['category']];
            unset($row['category']);

            Product::firstOrCreate(['name' => $row['name']], [
                ...$row,
                'category_id' => $category->id,
                'overview' => $row['summary'],
                'stock' => 10,
            ]);
        }
    }
}
