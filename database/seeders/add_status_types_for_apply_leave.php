<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_status_types_for_apply_leave extends Seeder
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
                'shortname' => 'LEAVE_STATUS',
                'longname' => 'LEAVE_STATUS',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'leave_status',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'LEAVE_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Pending',
                'longname' => 'Pending',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'Pending-02',
            ],
            [
                'shortname' => 'Cancelled',
                'longname' => 'Cancelled',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'cancelled-02',
            ],
            [
                'shortname' => 'Approved',
                'longname' => 'Approved',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'approved_02',
            ],
            [
                'shortname' => 'Escalated',
                'longname' => 'Escalated',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'escalated-02',
            ],
            [
                'shortname' => 'Rejected',
                'longname' => 'Rejected',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'rejected-02',
            ],
            [
                'shortname' => 'Waiting',
                'longname' => 'Waiting',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'waiting-02',
            ],
            [
                'shortname' => 'LOP',
                'longname' => 'LOP',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'lop-02',
            ],
           
        ]);
    }
}
