<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_lookup_lead_status extends Seeder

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
                'shortname' => 'LEAD_STATUS',
                'longname' => 'LEAD_STATUS',
                'seq' => 26,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'lead_status'
            ],        
        ]);

        $parent_source = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'LEAD_STATUS')
        ->value('id');
      
    DB::table('lookups')->insert([
        [
            'shortname' => 'New',
            'longname' => 'New',
            'seq' => 1,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'new',
        ],
        [
            'shortname' => 'Keeping in touch',
            'longname' => 'Keeping in touch',
            'seq' => 2,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'keeping_in_touch',
        ],
        [
            'shortname' => 'Looks promising',
            'longname' => 'Looks promising',
            'seq' => 3,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'looks_promising',
        ],
        [
            'shortname' => 'Sales Ready',
            'longname' => 'Sales Ready',
            'seq' => 4,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'sales_ready',
        ],
        [
            'shortname' => 'Converted',
            'longname' => 'Converted',
            'seq' => 5,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'converted',
        ],
        [
            'shortname' => 'Disqualified',
            'longname' => 'Disqualified',
            'seq' => 6,
            'parent_id' => $parent_source,
            'icon' => '',
            'slug' => 'disqualified',
        ],
        
    ]);
    }
}
