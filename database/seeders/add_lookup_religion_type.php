<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_religion_type extends Seeder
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
                'shortname' => 'RELIGION',
                'longname' => 'RELIGION',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'religion',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'RELIGION')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Hindu',
                'longname' => 'Hindu',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hindu',
            ],
            [
                'shortname' => 'Muslims',
                'longname' => 'Muslims',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'muslims',
            ],
            [
                'shortname' => 'Christians',
                'longname' => 'Christians',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'christians',
            ],
            [
                'shortname' => 'Sikhs',
                'longname' => 'Sikhs',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sikhs',
            ],
            [
                'shortname' => 'Buddhists',
                'longname' => 'Buddhists',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'buddhists',
            ],
           
        ]);
    }
}
