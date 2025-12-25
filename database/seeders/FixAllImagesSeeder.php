<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class FixAllImagesSeeder extends Seeder
{
    public function run(): void
    {
        // Specific images for known products
        $specificImages = [
            'Keripik Pisang Coklat' => 'https://images.unsplash.com/photo-1621451537084-482c73073a0f?auto=format&fit=crop&w=800&q=80',
            'Kopi Robusta Lampung' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=800&q=80',
            'Tas Anyaman Bambu' => 'https://images.unsplash.com/photo-1590874103328-3fabf87629ab?auto=format&fit=crop&w=800&q=80',
            'Sambal Bawang Botol' => 'https://images.unsplash.com/photo-1585238342024-78d387f4a707?auto=format&fit=crop&w=800&q=80',
            'Kaos Polos Cotton Combed' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80',
        ];

        // Generic pool for other products
        $genericImages = [
            'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80', // Food
            'https://images.unsplash.com/photo-1491637639811-60e2756cc1c7?auto=format&fit=crop&w=800&q=80', // Bag
            'https://images.unsplash.com/photo-1503342394128-c104d54dba01?auto=format&fit=crop&w=800&q=80', // Shirt
            'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=800&q=80', // Toys/General
        ];

        $products = Product::all();

        foreach ($products as $product) {
            $currentImage = $product->images()->first();
            
            // Skip if it is a local upload (doesn't start with http)
            if ($currentImage && !str_starts_with($currentImage->image_path, 'http')) {
                continue;
            }

            // Determine correct image
            $newImage = null;
            if (isset($specificImages[$product->name])) {
                $newImage = $specificImages[$product->name];
            } else {
                // If it's a generic factory name or old seeded one without specific match
                $newImage = $genericImages[array_rand($genericImages)];
            }

            // Update
            $product->images()->delete();
            $product->images()->create([
                'image_path' => $newImage
            ]);
        }
    }
}
