<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class lookup_relationship_type_seeder extends Seeder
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
                'shortname' => 'RELATIONSHIP_TYPE',
                'longname' => 'RELATIONSHIP_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'relationship',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'RELATIONSHIP_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Father',
                'longname' => 'Father',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'father',
            ],
            [
                'shortname' => 'Mother',
                'longname' => 'Mother',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'mother',
            ],
            [
                'shortname' => 'Sister',
                'longname' => 'Sister',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sister',
            ],
            [
                'shortname' => 'Son',
                'longname' => 'Son',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'son',
            ],
            [
                'shortname' => 'Daughter',
                'longname' => 'Daughter',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'daughter',
            ],
         
           
        ]);
    }
}
