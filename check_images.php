<?php

use App\Models\Product;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = Product::with('images')->get();

echo "Total Products: " . $products->count() . "\n";
foreach ($products as $product) {
    $count = $product->images->count();
    $path = $count > 0 ? $product->images->first()->image_path : 'NONE';
    echo "Product: [{$product->name}] - Images: {$count} - First Path: {$path}\n";
}
