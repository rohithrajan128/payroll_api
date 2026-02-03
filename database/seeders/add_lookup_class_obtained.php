<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_class_obtained extends Seeder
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
                'shortname' => 'CLASS_OBTAINED',
                'longname' => 'CLASS_OBTAINED',
                'seq' => 10,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'class_obtained',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'CLASS_OBTAINED')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'FCD',
                'longname' => 'First class with distinction',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'first_class_with_distinction',
            ],
            [
                'shortname' => 'FC',
                'longname' => 'First class',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'first_class',
            ],
            [
                'shortname' => 'SC',
                'longname' => 'Second class',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'second_class',
            ],
            [
                'shortname' => 'Pass',
                'longname' => 'Pass',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'pass',
            ],
            [
                'shortname' => 'Fail',
                'longname' => 'Fail',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'fail',
            ],
           
        ]);
    }

}
