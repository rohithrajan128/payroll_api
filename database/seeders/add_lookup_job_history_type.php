<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_job_history_type extends Seeder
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
                'shortname' => 'EMPLOYEE_TYPE',
                'longname' => 'EMPLOYEE_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'employee_type'
            ],
        ]);
    }
}
