<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // User::create([
        //     'name' => 'Admin',
        //     'email' => 'administrador@gmail.com',
        //     'password' => Hash::make('12345'),
        //     'phone' => '1111111111',
        //     'role' => 'Administrador',
        //     'prefix' => '+52',
        //     'status' => 'Activo'
        // ]);


        // User::create([
        //     'name' => 'Ejem',
        //     'email' => 'ejemplo@gmail.com',
        //     'password' => Hash::make('12345'),
        //     'phone' => '2222222222',
        //     'role' => 'Colaborador',
        //     'prefix' => '+52',
        //     'status' => 'No activo'
        // ]);




        User::factory()->count(15)->create();
    }
}
