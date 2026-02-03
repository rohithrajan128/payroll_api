<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_relation_type_for_bereavement_leave extends Seeder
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
                'shortname' => 'RELATION_TYPE',
                'longname' => 'RELATION_TYPE_FOR_BEREAVEMENT_LEAVE',
                'seq' => 10,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'relation_type_for_bereavement_leave'
            ],]);

              $parent = DB::table('lookups')
        ->select('id')
        ->where('longname', '=', 'RELATION_TYPE_FOR_BEREAVEMENT_LEAVE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);
   

      DB::table('lookups')->insert([
        [
            'shortname' => 'Brother',
            'longname' => 'Brother',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'brother',
        ],
         [
            'shortname' => 'Daughter',
            'longname' => 'Daughter',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'daughter',
        ],
        [
            'shortname' => 'Father',
            'longname' => 'Father',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'father',
        ],

        [
            'shortname' => 'Father-in-law',
            'longname' => 'Father-in-law',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'father_in_law',
        ],
        [
            'shortname' => 'Grand childrens',
            'longname' => 'Grand childrens',
            'seq' => 5,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'grand_childrens',
        ],
        [
            'shortname' => 'Grand father',
            'longname' => 'Grand father',
            'seq' => 6,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'grand_father',
        ],
        [
            'shortname' => 'Grand mother',
            'longname' => 'Grand mother',
            'seq' => 7,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'grand_mother',
        ],
        [
            'shortname' => 'Mother',
            'longname' => 'Mother',
            'seq' => 8,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'mother',
        ],
        
        [
            'shortname' => 'Mother-in-law',
            'longname' => 'Mother-in-law',
            'seq' => 9,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'mother_in_law',
        ],
        [
            'shortname' => 'Sister',
            'longname' => 'Sister',
            'seq' => 10,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'sister',
        ],
        [
            'shortname' => 'Son',
            'longname' => 'Son',
            'seq' => 11,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'son',
        ],
        [
            'shortname' => 'Son-in-law',
            'longname' => 'Son-in-law',
            'seq' => 12,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'son_in_law',
        ],
        [
            'shortname' => 'Daughter-in-law',
            'longname' => 'Daughter-in-law',
            'seq' => 13,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'daughter_in_law',
        ],
        [
            'shortname' => 'Spouse',
            'longname' => 'Spouse',
            'seq' => 14,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'spouse',
        ],
       

    ]);
}
}