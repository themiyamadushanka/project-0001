<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$app->instance('request', Request::create(getenv('APP_URL')));
$kernel->bootstrap();

foreach (['/' => 'id="products"', '/login' => 'Welcome back', '/register' => 'password_confirmation'] as $path => $marker) {
    $request = Request::create(rtrim(config('app.url'), '/').$path);
    $response = $kernel->handle($request);
    if (!$response->isOk() || !str_contains($response->getContent(), $marker)) {
        throw new RuntimeException("Preview check failed for $path");
    }
    $kernel->terminate($request, $response);
    echo "Preview OK: $path\n";
}
