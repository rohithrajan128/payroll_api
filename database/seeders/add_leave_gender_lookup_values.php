<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_leave_gender_lookup_values extends Seeder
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
                'shortname' => 'GENDER_LEAVE',
                'longname' => 'GENDER_LEAVE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'gender-1',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'GENDER_LEAVE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'All',
                'longname' => 'All',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'all',
            ],
            [
                'shortname' => 'Male',
                'longname' => 'Male',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'male-1',
            ],
            [
                'shortname' => 'Female',
                'longname' => 'Female',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'female-1',
            ],
            [
                'shortname' => 'Others',
                'longname' => 'Others',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'others-=1',
            ],

        ]);
    }
}
