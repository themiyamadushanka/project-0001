<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default admin and customer accounts (idempotent; set role explicitly since it is not fillable)
        $admin = User::updateOrCreate(
            ['email' => 'admin@rtstore.local'],
            [
                'name' => 'Store Admin',
                'password' => 'admin1234',
            ]
        );
        $admin->role = 'admin';
        $admin->save();

        $customer = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ]
        );
        $customer->role = 'customer';
        $customer->save();

        // 2. Categories from resources/rt/categories.json
        $categoryNames = json_decode(
            file_get_contents(resource_path('rt/categories.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $categoryIds = [];
        foreach ($categoryNames as $index => $name) {
            $category = Category::firstOrCreate(
                ['name' => $name],
                [
                    'image' => (string) $index,
                    'is_active' => true,
                ]
            );
            $categoryIds[$index] = $category->id;
        }

        // 3. Products from resources/rt/products.json
        $rawProducts = json_decode(
            file_get_contents(resource_path('rt/products.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $productIds = [];
        foreach ($rawProducts as $index => $row) {
            $product = Product::firstOrCreate(
                ['name' => $row[0]],
                [
                    'category_id' => $categoryIds[$row[1]],
                    'price' => $row[2],
                    'old_price' => $row[3],
                    'image' => (string) $row[4],
                    'summary' => $row[5],
                    'overview' => $row[5],
                    'specs' => [],
                    'warranty_months' => 12,
                    'stock' => 10,
                    'is_active' => true,
                ]
            );
            $productIds[$index] = $product->id;
        }

        // 4. Default coupon RT10 (10% off)
        Coupon::firstOrCreate(
            ['code' => 'RT10'],
            [
                'percent' => 10,
                'is_active' => true,
            ]
        );

        // 5. Default home banners
        $banners = [
            ['label' => 'Gaming laptops', 'product_index' => 0, 'image' => 'hero.png', 'link' => '#product/0', 'sort_order' => 1],
            ['label' => 'Gaming desktops', 'product_index' => 6, 'image' => 'desktop.png', 'link' => '#product/6', 'sort_order' => 2],
            ['label' => 'Premium audio', 'product_index' => 2, 'image' => 'audio.png', 'link' => '#product/2', 'sort_order' => 3],
        ];

        foreach ($banners as $banner) {
            Banner::firstOrCreate(
                ['label' => $banner['label']],
                [
                    'product_id' => $productIds[$banner['product_index']] ?? null,
                    'image' => $banner['image'],
                    'link' => $banner['link'],
                    'sort_order' => $banner['sort_order'],
                    'is_live' => true,
                ]
            );
        }

        // 6. Default store settings
        $settings = [
            'shipping_fee' => '500',
            'contact_phone' => '',
            'contact_facebook' => '',
            'contact_instagram' => '',
            'contact_youtube' => '',
            'promo_image' => 'deal.png',
            'promo_link' => '#deals',
            'promo_seconds' => '25',
            'promo_live' => '1',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
