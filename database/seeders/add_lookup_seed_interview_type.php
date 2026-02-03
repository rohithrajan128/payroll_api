<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_lookup_seed_interview_type extends Seeder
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
                'shortname' => 'INTERVIEW_TYPE',
                'longname' => 'INTERVIEW_TYPE',
                'seq' => 30,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'interview_type',
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'INTERVIEW_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Online Interiew',
            'longname' => 'Online Interiew',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'online_interview',
        ],
        [
            'shortname' => 'Phone',
            'longname' => 'Phone',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'phone',
        ],
        [
            'shortname' => 'Face to Face',
            'longname' => 'Face to Face',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'face_to_face',
        ],
        // [
        //     'shortname' => 'Section 4',
        //     'longname' => 'Section 4',
        //     'seq' => 4,
        //     'parent_id' => $parentid,
        //     'icon' => '',
        //     'slug' => 'section-4',
        // ],
        // [
        //     'shortname' => 'Section 5',
        //     'longname' => 'Section 5',
        //     'seq' => 5,
        //     'parent_id' => $parentid,
        //     'icon' => '',
        //     'slug' => 'section-5',
        // ],
        // [
        //     'shortname' => 'Section 6',
        //     'longname' => 'Section 6',
        //     'seq' => 6,
        //     'parent_id' => $parentid,
        //     'icon' => '',
        //     'slug' => 'section-6',
        // ],
        
   
                  

    ]);
    }
}
