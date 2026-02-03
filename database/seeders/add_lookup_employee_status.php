<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_employee_status extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lookups')->insert([
            [              
                'shortname' => 'EMPLOYEE_STATUS',
                'longname' => 'EMPLOYEE_STATUS',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'employeestatus'
            ],
        ]);
    }
}
