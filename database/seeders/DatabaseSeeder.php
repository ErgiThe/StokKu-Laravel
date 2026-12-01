<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockTransaction;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@stokku.com',
            'password' => bcrypt('password123'),
        ]);
    
        $cat1 = Category::create(['name' => 'Elektronik', 'description' => 'Perangkat elektronik harian']);
        $cat2 = Category::create(['name' => 'Alat Tulis', 'description' => 'Perlengkapan kantor dan sekolah']);

        $sup1 = Supplier::create(['name' => 'PT Maju Jaya', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 10']);
        $sup2 = Supplier::create(['name' => 'CV Sumber Makmur', 'phone' => '089876543210', 'address' => 'Jl. Sudirman No. 25']);

        $prod1 = Product::create([
            'category_id' => $cat1->id,
            'supplier_id' => $sup1->id,
            'sku' => 'ELK-001',
            'name' => 'Mouse Wireless',
            'stock' => 25,
            'price' => 125000,
        ]);

        StockTransaction::create([
            'product_id' => $prod1->id,
            'user_id' => $user->id,
            'type' => 'masuk',
            'quantity' => 25,
            'transaction_date' => now()->toDateString(),
            'notes' => 'Stock awal barang',
        ]);
    }
}