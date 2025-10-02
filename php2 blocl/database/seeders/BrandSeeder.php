<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run()
    {
        Brand::insert([
            ['name' => 'Al Fakher', 'slug' => 'al-fakher'],
            ['name' => 'Dark Side', 'slug' => 'dark-side'],
            ['name' => 'Tangiers', 'slug' => 'tangiers'],
            ['name' => 'Starbuzz', 'slug' => 'starbuzz'],
            ['name' => 'Black Burn', 'slug' => 'black-burn'],
            ['name' => 'Khalil Mamoon', 'slug' => 'khalil-mamoon'],
            ['name' => 'Amy', 'slug' => 'amy'],
        ]);
    }
}