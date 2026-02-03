<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_lookup_skills_proficiency extends Seeder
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
                'shortname' => 'SKILLS_PROFICIENCY',
                'longname' => 'SKILLS_PROFICIENCY',
                'seq' => 31,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'skills_proficiency',
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'SKILLS_PROFICIENCY')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Beginner',
            'longname' => 'Beginner',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'beginner',
        ],
        [
            'shortname' => 'Moderate',
            'longname' => 'Moderate',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'moderate',
        ],
        [
            'shortname' => 'Proficient ',
            'longname' => 'Proficient ',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'proficient ',
        ],
    ]);
    }
}
