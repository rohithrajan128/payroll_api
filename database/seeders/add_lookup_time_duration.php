<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_lookup_time_duration extends Seeder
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
                'shortname' => 'INTERVIEW_DURATION',
                'longname' => 'INTERVIEW_DURATION',
                'seq' => 30,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'interview_duration',
            ],]);

            $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'INTERVIEW_DURATION')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => '15 minutes',
                'longname' => '15 minutes',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => '15',
            ],
            [
                'shortname' => '30 minutes',
                'longname' => '30 minutes',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => '30',
            ],
            [
                'shortname' => '45 minutes',
                'longname' => '45 minutes',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => '45',
            ],
            [
                'shortname' => '60 minutes',
                'longname' => '60 minutes',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => '60',
            ],
        ]);

    }
}
