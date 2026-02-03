<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_marital_status_seeder extends Seeder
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
                'shortname' => 'MARITAL_STATUS',
                'longname' => 'MARITAL_STATUS',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'maritalstatus'
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'MARITAL_STATUS')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Single',
            'longname' => 'Single',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'single',
        ],
        [
            'shortname' => 'Married',
            'longname' => 'Married',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'married',
        ],
        [
            'shortname' => 'Divorced',
            'longname' => 'Divorced',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'divorced',
        ],
        [
            'shortname' => 'Widow',
            'longname' => 'Widow',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'widow',
        ],

    ]);
    }
}
