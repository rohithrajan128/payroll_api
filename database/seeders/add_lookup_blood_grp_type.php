<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_blood_grp_type extends Seeder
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
                'shortname' => 'BLOOD_GROUP',
                'longname' => 'BLOOD_GROUP',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'blood-group',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'BLOOD_GROUP')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'A+',
                'longname' => 'A+',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'a',
            ],
            [
                'shortname' => 'A-',
                'longname' => 'A-',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'a-2',
            ],
            [
                'shortname' => 'B+',
                'longname' => 'B+',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'b',
            ],
            [
                'shortname' => 'B-',
                'longname' => 'B-',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'b-2',
            ],
            [
                'shortname' => 'AB+',
                'longname' => 'AB+',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'ab',
            ],
            [
                'shortname' => 'AB-',
                'longname' => 'AB-',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'ab-2',
            ],
            [
                'shortname' => 'O+',
                'longname' => 'O+',
                'seq' => 7,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'o',
            ],
            [
                'shortname' => 'O-',
                'longname' => 'O-',
                'seq' => 8,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'O-2',
            ],
           
        ]);
    }
}
