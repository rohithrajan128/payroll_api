<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_basic_seeder extends Seeder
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
                'shortname' => 'GENDER',
                'longname' => 'GENDER',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'gender'
            ],
            [              
                'shortname' => 'SALUTATION',
                'longname' => 'SALUTATION',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'salutation'
            ],
            [              
                'shortname' => 'TEMPLATE_TYPE',
                'longname' => 'TEMPLATE_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'temptype',
            ],
            
            ]);
    }
}
