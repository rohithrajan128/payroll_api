<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_system_parameter_max_work_hours extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('system_parameter')->insert([
            [
                'parameter_name' => 'MAXIMUM_WORKING_HOURS',
                'parameter_value' => '8',
                'description' => 'Maximum working hours of an employee',
                'slug' => 'maximum_working_hours',
            ],
        ]);
    }
}
