<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_timesheet_taskstatus_seeder extends Seeder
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
                'shortname' => 'TASKSTATUS',
                'longname' => 'TASKSTATUS',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'taskstatus',
            ]]); //

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'TASKSTATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Completed',
                'longname' => 'Completed',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'completed',
            ],
            [
                'shortname' => 'In Progress',
                'longname' => 'In Progress',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'In Progress',
            ],
            [
                'shortname' => 'On Hold',
                'longname' => 'On Hold',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'onhold',
            ],
            
        ]);
    }
}
