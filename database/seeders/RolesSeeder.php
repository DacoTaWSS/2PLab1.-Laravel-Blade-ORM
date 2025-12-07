<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'admin', 'description' => 'Administrador del blog'],
            ['name' => 'editor', 'description' => 'Editor de publicaciones'],
            ['name' => 'lector', 'description' => 'Usuario lector'],
        ]);
    }
}
