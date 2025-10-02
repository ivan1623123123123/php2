<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            ['name' => 'Кальяны', 'slug' => 'hookahs', 'parent_id' => null],
            ['name' => 'Табак', 'slug' => 'tobacco', 'parent_id' => null],
            ['name' => 'Уголь', 'slug' => 'charcoal', 'parent_id' => null],
            ['name' => 'Чаши', 'slug' => 'bowls', 'parent_id' => null],
            ['name' => 'Аксессуары', 'slug' => 'accessories', 'parent_id' => null],
        ]);
    }
}