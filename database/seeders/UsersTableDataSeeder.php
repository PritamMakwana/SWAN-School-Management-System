<?php

namespace Database\Seeders;
use App\Models\User;

use Illuminate\Database\Seeder;

class UsersTableDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   
        User::create([
            'name' => 'admin',
            'type' => 'admin',
            'email' => 'admin@swan.com',
            'password' => bcrypt('admin@1234'),
        ]);
    }
}
