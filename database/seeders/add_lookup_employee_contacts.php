<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_employee_contacts extends Seeder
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
                'shortname' => 'EMPLOYEE_CONTACT',
                'longname' => 'EMPLOYEE_CONTACT',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'employee_contact'
            ],
        ]);
    }
}
