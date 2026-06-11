<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            ['id' => 1, 'name' => 'Laravel',      'details' => 'Laravel posts',      'created_at' => null, 'updated_at' => null],
            ['id' => 2, 'name' => 'PHP',           'details' => 'PHP posts',           'created_at' => null, 'updated_at' => null],
            ['id' => 3, 'name' => 'JQuery',        'details' => 'JQuery posts',        'created_at' => null, 'updated_at' => null],
            ['id' => 4, 'name' => 'NodeJS',        'details' => 'NodeJS posts',        'created_at' => null, 'updated_at' => null],
            ['id' => 5, 'name' => 'Ajax',          'details' => 'Ajax posts',          'created_at' => null, 'updated_at' => null],
            ['id' => 6, 'name' => 'Codeigniter',   'details' => 'Codeigniter posts',   'created_at' => null, 'updated_at' => null],
        ]);
    }
}
