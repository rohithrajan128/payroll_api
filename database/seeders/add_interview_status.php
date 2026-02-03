<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_interview_status extends Seeder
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
                'shortname' => 'INTERVIEW_STATUS',
                'longname' => 'INTERVIEW_STATUS',
                'seq' => 25,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'interview_status',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'INTERVIEW_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'Reviewed',
                'longname' => 'Reviewed',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'reveiwed',
            ],
            [
                'shortname' => 'Schedule Next Round',
                'longname' => 'Schedule Next Tound',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'schedule_next_round',
            ],
            [
                'shortname' => 'Shortlist',
                'longname' => 'Shortlist',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'shortlisted',
            ],
            [
                'shortname' => 'On Hold',
                'longname' => 'On Hold',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'onhold',
            ],
            [
                'shortname' => 'Rejected',
                'longname' => 'Rejected',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'rejected',
            ],
           

        ]);
    }
}
