<?php

namespace Database\Seeders;

use App\Models\Companies;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Companies::create([
            'name' => 'ABC Pvt Ltd',
            'email' => 'abc@gmail.com',
            'website' => 'www.abc.com'
        ]);

        Companies::create([
            'name' => 'XYZ Pvt Ltd',
            'email' => 'xyz@gmail.com',
            'website' => 'www.xyz.com'
        ]);
    }
}
