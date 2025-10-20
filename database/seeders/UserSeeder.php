<?php

namespace Database\Seeders;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
             User::factory()->create([
            'name' => 'adminapi',
            'email' => 'adminapi@gmail.com',
            'username'=>'Administrador de Api',
            'password' => 'Administrador$2024#locosMusic'
        ]);

        User::factory()->create([
            'name' => 'administradorapi',
            'email' => 'admonapi@gmail.com',
            'username'=>'Administrador de Api secundario',
            'password' => 'Administrador$2024#locosSeries'
        ]);

    }
}
