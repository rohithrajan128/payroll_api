<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_timesheet_approval_status extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {DB::table('lookups')->insert([
        [
            'shortname' => 'TIMESHEET_APPROVAL_STATUS',
            'longname' => 'TIMESHEET_APPROVAL_STATUS',
            'seq' => 1,
            'parent_id' => 0,
            'icon' => '',
            'slug' => 'timesheetapprovalstatus',
        ]]); //

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'TIMESHEET_APPROVAL_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
           
            [
                'shortname' => 'Approved',
                'longname' => 'Approved',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'approved',
            ],
            [
                'shortname' => 'Rejected',
                'longname' => 'Rejected',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'rejected',
            ],
        ]);
    }
}
