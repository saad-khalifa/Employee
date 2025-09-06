<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\Department::create(['name' => 'HR']);
    \App\Models\Department::create(['name' => 'Finance']);
    \App\Models\Department::create(['name' => 'Development']);
    \App\Models\Department::create(['name' => 'Marketing']);
}

}
