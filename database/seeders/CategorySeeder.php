<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Travel', 'Education', 'Tech'];

    foreach ($categories as $cat) {
        \App\Models\Category::firstOrCreate(['name' => $cat]);
     
    }
}
}