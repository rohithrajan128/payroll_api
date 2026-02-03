<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_employee_skills_header_type extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lookups')->insert([            
       'shortname' => 'TECHNICAL_SKILLS_HEADER',
        'longname' => 'TECHNICAL_SKILLS_HEADER',
        'seq' => 1,
        'parent_id' => 0,
        'icon' => '',
        'slug' => 'technicalskillsheader',
    ]);
    }
}
