<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class UpdateProductImagesSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            'Keripik Pisang Coklat' => 'https://images.unsplash.com/photo-1604543166567-27ba49f50f22?auto=format&fit=crop&w=800&q=80', // Chips/Snack
            'Kopi Robusta Lampung' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=800&q=80', // Coffee beans
            'Tas Anyaman Bambu' => 'https://images.unsplash.com/photo-1590874103328-3fabf87629ab?auto=format&fit=crop&w=800&q=80', // Woven bag
            'Sambal Bawang Botol' => 'https://images.unsplash.com/photo-1585238342024-78d387f4a707?auto=format&fit=crop&w=800&q=80', // Chili sauce
            'Kaos Polos Cotton Combed' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80', // T-shirt
        ];

        foreach ($products as $name => $url) {
            $product = Product::where('name', $name)->first();
            if ($product) {
                // Remove old images
                $product->images()->delete();
                
                // Add new realistic image
                $product->images()->create([
                    'image_path' => $url
                ]);
            }
        }
    }
}
