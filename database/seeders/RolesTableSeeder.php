<?php

namespace Database\Seeders;

use App\Models\RolesModel;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RolesModel::create([
            'name' => 'Admin',
            'priority' => 0,
            'slug' => 'admin',
        ]);
        RolesModel::create([
            'name' => 'Directorate',
            'priority' => 1,
            'slug' => 'directorate',
        ]);
        RolesModel::create([
            'name' => 'Training',
            'priority' => 2,
            'slug' => 'training',
        ]);
        RolesModel::create([
            'name' => 'Group',
            'priority' => 3,
            'slug' => 'group',
        ]);
        RolesModel::create([
            'name' => 'Unit',
            'priority' => 4,
            'slug' => 'unit',
        ]);
    }
}
