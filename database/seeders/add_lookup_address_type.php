<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_address_type extends Seeder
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
                'shortname' => 'ADDRESS_TYPE',
                'longname' => 'ADDRESS_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'address_type'
            ],
        ]);
    }
}
