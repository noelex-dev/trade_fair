<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExhibitorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('exhibitors')->insert([
            ['name' => 'Apple', 'country' => 'America', 'category' => 'Technology', 'website' => 'https://apple.com'],
            ['name' => 'Sony', 'country' => 'Japan', 'category' => 'Electronics', 'website' => 'https://sony.com'],
            ['name' => 'Huawei', 'country' => 'China', 'category' => 'Technology', 'website' => 'https://huawei.com'],
            ['name' => 'Samsung', 'country' => 'South Korea', 'category' => 'Electronics', 'website' => 'https://samsung.com'],
            ['name' => 'Asus', 'country' => 'Taiwan', 'category' => 'Computing', 'website' => 'https://asus.com'],
        ]);
    }
}
