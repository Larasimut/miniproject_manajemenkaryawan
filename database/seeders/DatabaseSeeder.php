<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Employee;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Department::factory()->count(5)->create()->each(function($dept){
            Employee::factory()->count(10)->create(['department_id' => $dept->id]);
        });
    }
}
