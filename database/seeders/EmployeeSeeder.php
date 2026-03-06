<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Employee::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'company_id' => 1,
            'email' => 'john@gmail.com',
            'phone' => '9876543210'
        ]);

        Employee::create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'company_id' => 2,
            'email' => 'jane@gmail.com',
            'phone' => '9876543211'
        ]);
    }
}
