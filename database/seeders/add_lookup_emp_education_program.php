<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_emp_education_program extends Seeder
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
                'shortname' => 'PROGRAM',
                'longname' => 'EDUCATION_PROGRAM',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'educationprogram'
            ],
        ]);
    }
}
