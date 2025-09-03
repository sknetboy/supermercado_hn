<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $cats = ['Lácteos', 'Bebidas', 'Abarrotes', 'Limpieza', 'Higiene'];
        foreach ($cats as $c) {
            \App\Models\Category::create([
                'name' => $c,
                'slug' => Str::slug($c)
            ]);
        }
    }
}

