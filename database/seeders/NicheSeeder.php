<?php

namespace Database\Seeders;

use App\Models\Niche;
use Illuminate\Database\Seeder;

class NicheSeeder extends Seeder
{
    public function run(): void
    {
        $niches = [
            ['slug' => 'fesyen', 'name_ms' => 'Fesyen', 'name_en' => 'Fashion', 'icon_key' => 'fesyen', 'sort_order' => 1],
            ['slug' => 'kecantikan', 'name_ms' => 'Kecantikan', 'name_en' => 'Beauty', 'icon_key' => 'kecantikan', 'sort_order' => 2],
            ['slug' => 'makanan', 'name_ms' => 'Makanan', 'name_en' => 'Food', 'icon_key' => 'makanan', 'sort_order' => 3],
            ['slug' => 'gadget', 'name_ms' => 'Gadget', 'name_en' => 'Gadget', 'icon_key' => 'gadget', 'sort_order' => 4],
            ['slug' => 'kesihatan', 'name_ms' => 'Kesihatan', 'name_en' => 'Health', 'icon_key' => 'kesihatan', 'sort_order' => 5],
            ['slug' => 'parenting', 'name_ms' => 'Parenting', 'name_en' => 'Parenting', 'icon_key' => 'parenting', 'sort_order' => 6],
            ['slug' => 'bisnes', 'name_ms' => 'Bisnes', 'name_en' => 'Business', 'icon_key' => 'bisnes', 'sort_order' => 7],
            ['slug' => 'travel', 'name_ms' => 'Travel', 'name_en' => 'Travel', 'icon_key' => 'travel', 'sort_order' => 8],
        ];

        foreach ($niches as $niche) {
            Niche::updateOrCreate(['slug' => $niche['slug']], $niche);
        }
    }
}
