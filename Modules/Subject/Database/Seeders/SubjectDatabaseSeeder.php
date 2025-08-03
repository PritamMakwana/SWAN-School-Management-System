<?php

namespace Modules\Subject\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Subject\Entities\Subject;

class SubjectDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjectArray = ['Hindi', 'English', 'Maths', 'Physics', 'Chemistry', 'Biology', 'Sanskrit'];
        foreach ($subjectArray as $subject) {
            Subject::create([
                'subject_name' => $subject
            ]);
        }
    }
}
