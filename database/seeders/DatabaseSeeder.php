<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

// Seeder untuk data awal aplikasi
class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder database.
     */
    public function run(): void
    {
        // Buat akun admin default
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // Buat kategori default
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Produk elektronik dan gadget'],
            ['name' => 'Pakaian', 'description' => 'Pakaian pria dan wanita'],
            ['name' => 'Furniture', 'description' => 'Mebel dan perabotan rumah'],
            ['name' => 'Makanan & Minuman', 'description' => 'Produk makanan dan minuman'],
            ['name' => 'Kesehatan', 'description' => 'Produk kesehatan dan kecantikan'],
            ['name' => 'Olahraga', 'description' => 'Peralatan olahraga'],
            ['name' => 'Buku', 'description' => 'Buku dan media cetak'],
            ['name' => 'Mainan', 'description' => 'Mainan anak-anak'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description']]
            );
        }

        // Buat produk contoh
        $elektronik = Category::where('name', 'Elektronik')->first();
        $pakaian = Category::where('name', 'Pakaian')->first();
        $furniture = Category::where('name', 'Furniture')->first();

        // Laptop
        $laptop = Product::firstOrCreate(
            ['name' => 'Laptop Gaming ASUS ROG'],
            [
                'description' => 'Laptop gaming dengan prosesor Intel Core i9 dan GPU RTX 4090. Layar 4K 120Hz untuk pengalaman gaming ultimate.',
                'price' => 25000000,
                'stock' => 5,
            ]
        );
        $laptop->categories()->syncWithoutDetaching([$elektronik->id]);

        // Smartphone
        $smartphone = Product::firstOrCreate(
            ['name' => 'Samsung Galaxy S24 Ultra'],
            [
                'description' => 'Smartphone flagship dengan layar AMOLED 6.8" 120Hz, kamera 200MP, dan baterai 5000mAh.',
                'price' => 16000000,
                'stock' => 10,
            ]
        );
        $smartphone->categories()->syncWithoutDetaching([$elektronik->id]);

        // Kaos
        $kaos = Product::firstOrCreate(
            ['name' => 'Kaos Premium Cotton'],
            [
                'description' => 'Kaos berkualitas tinggi dari bahan 100% cotton organik yang nyaman dan tahan lama.',
                'price' => 150000,
                'stock' => 50,
            ]
        );
        $kaos->categories()->syncWithoutDetaching([$pakaian->id]);

        // Sofa
        $sofa = Product::firstOrCreate(
            ['name' => 'Sofa L-Shape Modern'],
            [
                'description' => 'Sofa L berbentuk modern dengan desain minimalis, cocok untuk ruang keluarga contemporary.',
                'price' => 8000000,
                'stock' => 3,
            ]
        );
        $sofa->categories()->syncWithoutDetaching([$furniture->id]);
    }
}

