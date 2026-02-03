<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_lookup_lead_source extends Seeder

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
                'shortname' => 'LEAD_SOURCE',
                'longname' => 'LEAD_SOURCE',
                'seq' => 25,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'lead_source'
            ],        
        ]);

        $parent_source = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'LEAD_SOURCE')
        ->value('id');
      
    DB::table('lookups')->insert([
        [
            'shortname' => 'Social media',
            'longname' => 'Social media',
            'seq' => 1,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'Social_media',
        ],
        [
            'shortname' => 'Banner',
            'longname' => 'Banner',
            'seq' => 2,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'Banner',
        ],
        [
            'shortname' => 'Advertisement',
            'longname' => 'Advertisement',
            'seq' => 3,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'Advertisement',
        ],

    ]);
    }
}
