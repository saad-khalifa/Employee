<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\Employee::create([
        'name' => 'John',
        'email' => 'johndoe@example.com',
        'department_id' => 1,
        'salary' => 5000.00
    ]);
    \App\Models\Employee::create([
        'name' => 'saad',
        'email' => 'saad@example.com',
        'department_id' => 2,
        'salary' => 4000.00
    ]);
    \App\Models\Employee::create([
        'name' => 'sara',
        'email' => 'sara@example.com',
        'department_id' => 3,
        'salary' => 3000.00
    ]);
    \App\Models\Employee::create([
        'name' => 'sameh',
        'email' => 'sameh@example.com',
        'department_id' => 4,
        'salary' => 2000.00
    ]);
}

}
