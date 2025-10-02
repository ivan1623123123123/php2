<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::insert([
            [
                'name' => 'Al Fakher — Яблоко',
                'description' => 'Классический яблочный вкус с нотками свежести. 50 г.',
                'price' => 450.00,
                'image' => 'alfakher_apple.jpg',
                'category_id' => 2,
                'brand_id' => 1,
            ],
            [
                'name' => 'Black Burn — Кокосовый уголь',
                'description' => 'Долгий жар, без постороннего запаха. Упаковка 1 кг.',
                'price' => 890.00,
                'image' => 'blackburn_coal.jpg',
                'category_id' => 3,
                'brand_id' => 5,
            ],
            [
                'name' => 'Khalil Mamoon — Classic',
                'description' => 'Ручная работа, медь + нержавеющая сталь. Высота 70 см.',
                'price' => 12500.00,
                'image' => 'km_classic.jpg',
                'category_id' => 1,
                'brand_id' => 6,
            ],
            [
                'name' => 'Amy — Фосфорная чаша',
                'description' => 'Для плотной укладки табака. Подходит для большинства кальянов.',
                'price' => 650.00,
                'image' => 'amy_phosphorus_bowl.jpg',
                'category_id' => 4,
                'brand_id' => 7,
            ],
        ]);
    }
}