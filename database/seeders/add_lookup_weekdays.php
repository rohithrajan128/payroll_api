<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_weekdays extends Seeder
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
                'shortname' => 'WEEKDAYS',
                'longname' => 'WEEKDAYS',
                'seq' => 12,
                'parent_id' =>0,
                'icon' => '',
                'slug' => 'weekdays',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'WEEKDAYS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
         
            [
                'shortname' => 'Monday',
                'longname' => 'Monday',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-monday',
            ],
            [
                'shortname' => 'Tuesday',
                'longname' => 'Tuesday',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-tuesday',
            ],
            [
                'shortname' => 'Wednesday',
                'longname' => 'Wednesday',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-wednesday',
            ],
            [
                'shortname' => 'Thursday',
                'longname' => 'Thursday',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-thursday',
            ],
            [
                'shortname' => 'Friday',
                'longname' => 'Friday',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-friday',
            ],
            [
                'shortname' => 'Saturday',
                'longname' => 'Saturday',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-saturday',
            ],
            [
                'shortname' => 'Sunday',
                'longname' => 'Sunday',
                'seq' => 7,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'weekdays-sunday',
            ],
           
        ]);
    }
}
