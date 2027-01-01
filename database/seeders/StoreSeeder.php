<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        // Default coupon RT10 (10% off)
        Coupon::firstOrCreate(
            ['code' => 'RT10'],
            [
                'percent' => 10,
                'is_active' => true,
            ]
        );

        // Default home banners
        $banners = [
            ['label' => 'Gaming laptops', 'product' => 'ASUS ROG Strix G16', 'image' => 'hero.png', 'sort_order' => 1],
            ['label' => 'Gaming desktops', 'product' => 'RT Nova Gaming PC', 'image' => 'desktop.png', 'sort_order' => 2],
            ['label' => 'Premium audio', 'product' => 'Sony WH-1000XM5', 'image' => 'audio.png', 'sort_order' => 3],
        ];

        foreach ($banners as $banner) {
            $productId = Product::where('name', $banner['product'])->value('id');
            Banner::firstOrCreate(
                ['label' => $banner['label']],
                [
                    'product_id' => $productId,
                    'image' => $banner['image'],
                    'link' => $productId ? "#products/$productId" : '#shop',
                    'sort_order' => $banner['sort_order'],
                    'is_live' => true,
                ]
            );
        }

        // Default store settings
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
