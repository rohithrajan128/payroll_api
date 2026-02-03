<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_timesheet_status_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {DB::table('lookups')->insert([
        [
            'shortname' => 'TIMESHEETSTATUS',
            'longname' => 'TIMESHEETSTATUS',
            'seq' => 1,
            'parent_id' => 0,
            'icon' => '',
            'slug' => 'timesheettatus',
        ]]); //

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'TIMESHEETSTATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'REJECTED BY MANAGER',
                'longname' => 'REJECTED BY MANAGER',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'rejectedbyManager',
            ],
            [
                'shortname' => 'APPROVED BY MANAGER',
                'longname' => 'APPROVED BY MANAGER',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'approvedbyManager',
            ],
            [
                'shortname' => 'NOT YET SUBMITTED BY YOU',
                'longname' => 'NOT YET SUBMITTED BY YOU',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'notyetsubmittedbyyou',
            ],
            [
                'shortname' => 'NOT YET SEEN BY MANAGER',
                'longname' => 'NOT YET SEEN BY MANAGER',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'notyetseenbyManager',
            ],
        ]);
    }
}
