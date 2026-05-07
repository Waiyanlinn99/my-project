<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            'ename' => Str::random(10),
            'epassword' => Str::random(10),
            'estatus' =>  'yes',
            'estartdate'=> fake()->dateTimeBetween('-10 years', '-1 year'),
        ]);
    }
}
