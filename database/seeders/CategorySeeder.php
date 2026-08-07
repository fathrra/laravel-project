<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'TEKNOLOGI' => 'teknologi',
            'PENDIDIDKAN' => 'pendididkan',
            'KESANTRIAN' => 'kesantrian',
            'EKONOMI' => 'ekonomi',
        ];

        foreach ($categories as $name => $slug) {
            Category::create(['name' => $name, 'slug' => $slug]);
        }
    }
}
