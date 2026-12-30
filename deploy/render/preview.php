<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$app->instance('request', Request::create(getenv('APP_URL')));
$kernel->bootstrap();

// Seed only the sample catalog. StoreSeeder also creates known demo credentials.
$catalog = fn ($name) => json_decode(file_get_contents(resource_path("rt/$name.json")), true, 512, JSON_THROW_ON_ERROR);
foreach ($catalog('categories') as $index => $name) {
    $categories[$index] = Category::firstOrCreate(['name' => $name], ['image' => (string) $index]);
}
foreach ($catalog('products') as [$name, $category, $price, $oldPrice, $image, $summary]) {
    Product::firstOrCreate(['name' => $name], [
        'category_id' => $categories[$category]->id,
        'price' => $price,
        'old_price' => $oldPrice,
        'image' => (string) $image,
        'summary' => $summary,
        'overview' => $summary,
        'specs' => [],
        'stock' => 10,
    ]);
}

foreach (['/' => 'id="products"', '/login' => 'Welcome back', '/register' => 'password_confirmation'] as $path => $marker) {
    $request = Request::create(rtrim(config('app.url'), '/').$path);
    $response = $kernel->handle($request);
    if (!$response->isOk() || !str_contains($response->getContent(), $marker)) {
        throw new RuntimeException("Preview check failed for $path");
    }
    $kernel->terminate($request, $response);
    echo "Preview OK: $path\n";
}
