<?php

namespace Modules\Division\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Division\Entities\Division;
use Modules\Division\Database\Seeders\DivisionSeeder;

class DivisionDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            'Class 1',
            'Class 2',
            'Class 3',
            'Class 4',
            'Class 5',
            'Class 6',
            'Class 7',
            'Class 8',
            'Class 9',
            'Class 10'
        ];

        foreach ($classes as $class) {
            Division::create([
                'class_name' => $class
            ]);
        }

    }
}
