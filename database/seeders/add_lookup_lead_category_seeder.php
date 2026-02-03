<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_lead_category_seeder extends Seeder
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
                'shortname' => 'LEAD_CATEGORY',
                'longname' => 'LEAD_CATEGORY',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'lead_category'
            ],
        ]);
    }
}
