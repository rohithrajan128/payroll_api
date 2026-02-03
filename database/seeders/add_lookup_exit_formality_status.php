<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class add_lookup_exit_formality_status extends Seeder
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
                'shortname' => 'EXIT_FORMALITIES_STATUS',
                'longname' => 'EXIT_FORMALITIES_STATUS',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'exit_formalities_status',
            ],
            [
                'shortname' => 'NOTICE_PERIOD_STATUS',
                'longname' => 'NOTICE_PERIOD_STATUS',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'notice_period_status',
            ],

        ]);
        $quotes = ['[', ']'];
        $parent1 = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'NOTICE_PERIOD_STATUS')
            ->pluck('id');
        $parentid1 = str_replace($quotes, '', $parent1);  

        $parent2= DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'EXIT_FORMALITIES_STATUS')
            ->pluck('id');
        $parentid2 = str_replace($quotes, '', $parent2);  


        DB::table('lookups')->insert([
            [
                'shortname' => 'Completed',
                'longname' => 'Completed',
                'seq' => 1,
                'parent_id' => $parentid2,
                'icon' => '',
                'slug' => 'completed',
            ],
            [
                'shortname' => 'Pending',
                'longname' => 'Pending',
                'seq' => 1,
                'parent_id' => $parentid2,
                'icon' => '',
                'slug' => 'pending',
            ],
            [
                'shortname' => 'Served',
                'longname' => 'Served',
                'seq' => 1,
                'parent_id' => $parentid1,
                'icon' => '',
                'slug' => 'served',
            ],
            [
                'shortname' => 'Not Served',
                'longname' => 'Not Served',
                'seq' => 1,
                'parent_id' => $parentid1,
                'icon' => '',
                'slug' => 'served',
            ],
        ]);
    }
}
