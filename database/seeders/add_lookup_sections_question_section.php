<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_sections_question_section extends Seeder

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
                'shortname' => 'SECTIONS',
                'longname' => 'SECTIONS',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'sections'
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'SECTIONS')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Section 1',
            'longname' => 'Section 1',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-1',
        ],
        [
            'shortname' => 'Section 2',
            'longname' => 'Section 2',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-2',
        ],
        [
            'shortname' => 'Section 3',
            'longname' => 'Section 3',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-3',
        ],
        [
            'shortname' => 'Section 4',
            'longname' => 'Section 4',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-4',
        ],
        [
            'shortname' => 'Section 5',
            'longname' => 'Section 5',
            'seq' => 5,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-5',
        ],
        [
            'shortname' => 'Section 6',
            'longname' => 'Section 6',
            'seq' => 6,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-6',
        ],
        [
            'shortname' => 'Section 7',
            'longname' => 'Section 7',
            'seq' => 7,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-7',
        ],
        [
            'shortname' => 'Section 8',
            'longname' => 'Section 8',
            'seq' => 8,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-8',
        ],
        [
            'shortname' => 'Section 9',
            'longname' => 'Section 9',
            'seq' => 9,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-9',
        ],
        [
            'shortname' => 'Section 10',
            'longname' => 'Section 10',
            'seq' => 10,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'section-10',
        ],
                  

    ]);
    }
}
