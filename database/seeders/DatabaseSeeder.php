<?php

namespace Database\Seeders;

use App\Models\Timezone;
use Illuminate\Database\Seeder;
use Modules\Configurations\Database\Seeders\ConfigurationsDatabaseSeeder;
use Modules\Division\Database\Seeders\DivisionDatabaseSeeder;
use Modules\Role\Database\Seeders\AdminRolesSeederTableSeeder;
use Modules\Subject\Database\Seeders\SubjectDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(ConfigurationsDatabaseSeeder::class);
        // $this->call(UsersTableDataSeeder::class);
        // $this->call(TimezoneSeeder::class);
        $this->call(DivisionDatabaseSeeder::class);
        $this->call(SubjectDatabaseSeeder::class);
    }
}
