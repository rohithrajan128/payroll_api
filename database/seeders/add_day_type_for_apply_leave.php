<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_day_type_for_apply_leave extends Seeder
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
                'shortname' => 'DAY_TYPE',
                'longname' => 'DAY_TYPE_IN_APPLY_LEAVE',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'day_type',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'DAY_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Full Day',
                'longname' => 'Full Day',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'full_day',
            ],
            [
                'shortname' => 'First Half',
                'longname' => 'First Half',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'first_half',
            ],
            [
                'shortname' => 'Second Half',
                'longname' => 'Second Half',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'second_half',
            ],
           
        ]);
    }
}
