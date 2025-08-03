<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RolesModel;

class BoardCertificateTypesRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RolesModel::create([
            'name' => 'Board A',
            'priority' => '6',
            'slug' => 'board-a',
        ]);
        RolesModel::create([
            'name' => 'Board B',
            'priority' => '7',
            'slug' => 'board-b',
        ]);
        RolesModel::create([
            'name' => 'Board C',
            'priority' => '8',
            'slug' => 'board-c',
        ]);
    }
}
