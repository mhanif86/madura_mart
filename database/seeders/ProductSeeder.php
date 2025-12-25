<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Umkm;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have some categories
        if (Category::count() == 0) {
            $categories = [
                ['name' => 'Makanan', 'slug' => 'makanan'],
                ['name' => 'Minuman', 'slug' => 'minuman'],
                ['name' => 'Kerajinan', 'slug' => 'kerajinan'],
                ['name' => 'Fashion', 'slug' => 'fashion'],
                ['name' => 'Jasa', 'slug' => 'jasa'],
            ];
            foreach ($categories as $cat) {
                Category::create($cat);
            }
        }

        $categories = Category::all();

        // Get the first owner/umkm relative to seed, or create one if none
        $umkm = Umkm::first();
        if (!$umkm) {
            // Need a user first
            $user = User::where('role', 'owner')->first();
            if (!$user) {
                 $user = User::factory()->create([
                    'name' => 'Owner Demo',
                    'email' => 'owner@demo.com',
                    'password' => bcrypt('password'),
                    'role' => 'owner',
                ]);
            }
            $umkm = Umkm::create([
                'user_id' => $user->id,
                'name' => 'UMKM Maju Jaya',
                'description' => 'UMKM contoh untuk demo produk.',
                'address' => 'Jl. Merdeka No. 1',
            ]);
        }

        $products = [
            [
                'name' => 'Keripik Pisang Coklat',
                'description' => 'Keripik pisang renyah dengan balutan coklat lumer.',
                'price' => 15000,
                'stock' => 50,
                'category_ids' => $categories->whereIn('slug', ['makanan'])->pluck('id'),
            ],
            [
                'name' => 'Kopi Robusta Lampung',
                'description' => 'Biji kopi asli Lampung dengan aroma kuat dan rasa nikmat.',
                'price' => 45000,
                'stock' => 20,
                'category_ids' => $categories->whereIn('slug', ['minuman'])->pluck('id'),
            ],
            [
                'name' => 'Tas Anyaman Bambu',
                'description' => 'Tas cantik ramah lingkungan, dibuat oleh pengrajin lokal.',
                'price' => 75000,
                'stock' => 10,
                'category_ids' => $categories->whereIn('slug', ['kerajinan', 'fashion'])->pluck('id'),
            ],
            [
                'name' => 'Sambal Bawang Botol',
                'description' => 'Sambal pedas nampol, cocok untuk teman makan nasi.',
                'price' => 20000,
                'stock' => 30,
                'category_ids' => $categories->whereIn('slug', ['makanan'])->pluck('id'),
            ],
            [
                'name' => 'Kaos Polos Cotton Combed',
                'description' => 'Kaos nyaman dipakai sehari-hari, bahan adem.',
                'price' => 50000,
                'stock' => 100,
                'category_ids' => $categories->whereIn('slug', ['fashion'])->pluck('id'),
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create([
                'umkm_id' => $umkm->id,
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);

            if (isset($data['category_ids'])) {
                $product->categories()->attach($data['category_ids']);
            }

            // Assign specific images based on product name
            $images = [
                'Keripik Pisang Coklat' => 'https://images.unsplash.com/photo-1621451537084-482c73073a0f?auto=format&fit=crop&w=800&q=80',
                'Kopi Robusta Lampung' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=800&q=80',
                'Tas Anyaman Bambu' => 'https://images.unsplash.com/photo-1590874103328-3fabf87629ab?auto=format&fit=crop&w=800&q=80',
                'Sambal Bawang Botol' => 'https://images.unsplash.com/photo-1585238342024-78d387f4a707?auto=format&fit=crop&w=800&q=80',
                'Kaos Polos Cotton Combed' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80',
            ];

            // Use specific image if available, otherwise placeholder
            $imageUrl = $images[$data['name']] ?? 'https://ui-avatars.com/api/?name=' . urlencode($data['name']) . '&background=random&size=400';

            $product->images()->create([
                'image_path' => $imageUrl
            ]);
        }
    }
}
