<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_reporting_based_on extends Seeder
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
                'shortname' => 'REPORTING_BASED_ON',
                'longname' => 'REPORTING_BASED_ON',
                'seq' => 12,
                'parent_id' =>0,
                'icon' => '',
                'slug' => 'reportingbasedon',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'REPORTING_BASED_ON')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
         
            [
                'shortname' => 'Calender Year',
                'longname' => 'Calender Year',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'calender-monday',
            ],
            [
                'shortname' => 'Financial Year',
                'longname' => 'Financial Year',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'financial-year',
            ],
        ]);
    }
}
