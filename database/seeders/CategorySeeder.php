<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Завтраки', 'color' => '#FF6B6B'],
            ['name' => 'Супы', 'color' => '#4ECDC4'],
            ['name' => 'Основные блюда', 'color' => '#45B7D1'],
            ['name' => 'Салаты', 'color' => '#96CEB4'],
            ['name' => 'Десерты', 'color' => '#FFEAA7'],
            ['name' => 'Выпечка', 'color' => '#DDA0DD'],
            ['name' => 'Напитки', 'color' => '#98D8C8'],
            ['name' => 'Закуски', 'color' => '#F7DC6F'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'color' => $category['color'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Категории созданы успешно!');
    }
}