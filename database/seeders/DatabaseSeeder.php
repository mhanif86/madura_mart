<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Categories
        $categories = \App\Models\Category::factory(5)->create();

        // Create Owners with UMKMs and Products
        \App\Models\User::factory(10)->create(['role' => 'owner'])->each(function ($user) use ($categories) {
            $umkm = \App\Models\Umkm::factory()->create(['user_id' => $user->id]);
            
            \App\Models\Product::factory(5)->create(['umkm_id' => $umkm->id])->each(function ($product) use ($categories) {
                $product->categories()->attach($categories->random(2));
            });
        });

        // Add additional realistic products
        $this->call(ProductSeeder::class);
    }
}
