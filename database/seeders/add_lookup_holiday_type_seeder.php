<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_holiday_type_seeder extends Seeder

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
                'shortname' => 'HOLIDAY_TYPE',
                'longname' => 'HOLIDAY_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'holidaytype'
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'HOLIDAY_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'General',
            'longname' => 'General',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'general',
        ],
        [
            'shortname' => 'Restricted',
            'longname' => 'Restricted',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'restricted',
        ],
            

    ]);
    }
}
