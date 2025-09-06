<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class, // إذا كان لديك Seeder للمستخدمين
            DepartmentSeeder::class,
            EmployeeSeeder::class
        ]);
    }
}
