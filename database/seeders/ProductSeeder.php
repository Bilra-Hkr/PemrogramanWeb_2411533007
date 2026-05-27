<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([[
            'name' => 'Laptop',
            'price' => 700000,
            'description' => 'Laptop untuk Pemrograman',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Mouse',
            'price' => 150000,
            'description' => 'Mouse Wireless',
            'created_at' => now(),
            'updated_at' => now(),
        ]
        ]);
        
    }
}
