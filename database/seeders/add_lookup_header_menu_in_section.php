<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_header_menu_in_section extends Seeder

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
                'shortname' => 'HEADER_MENU_SECTION',
                'longname' => 'HEADER_MENU_SECTION',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'header_menu_section'
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'HEADER_MENU_SECTION')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Exit Interview Process',
            'longname' => 'Exit Interview Process',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'exit_interview_process',
        ],
        [
            'shortname' => 'Performance Review',
            'longname' => 'Performance Review',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'performance_review',
        ],
            

    ]);
    }
}
