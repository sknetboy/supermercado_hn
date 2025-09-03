<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $milk = \App\Models\Category::where('name', 'Lácteos')->first();
        \App\Models\Product::create([
            'category_id' => $milk->id,
            'name' => 'Leche entera 1L',
            'barcode' => '7501234567890',
            'unit' => 'lt',
            'cost' => 20.00,
            'price' => 28.00,
            'tax_rate' => 15.00, // ajusta a tu contexto
            'stock' => 50,
            'min_stock' => 5,
            'is_active' => true,
        ]);
    }
}

