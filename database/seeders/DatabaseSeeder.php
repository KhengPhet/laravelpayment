<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
         $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
        ]);


        Product::create([
            'name' => '17 pro max',
            'description' => 'This is a sample product description.',
            'price' => 1299,
            'image' => 'https://www.phonestablets.co.ke/wp-content/uploads/2025/06/apple-iphone-17-pro-max-cosmic-orange-official-image.webp',
        ]);
        Product::create([
            'name' => 'Samsung Galaxy S25 Ultra',
            'description' => 'This is another product description.',
            'price' => 879,
            'image' => 'https://mdsmobile.ae/cdn/shop/files/sm-s938_galaxys25ultra_front_titaniumgray_241107_8bcd2867-b7e3-4024-9f6d-bd96556e5343_1200x.png?v=1754053503',
        ]);

    }
}
