<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_menu_leave extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        {
            DB::table('menus')->insert([
                [
                    'is_header' => 0,
                    'title' => 'Leave',
                    'href' => '',
                    'parent_id' => 0,
                    'seq' => 4,
                    'icon' => 'fa fa-thumb-tack',
                    'slug' => 'leave',
                ],
            ]);
            $parentid = DB::table('menus')
                ->select('id')
                ->where('title', '=', 'Leave')
                ->first(['id'])->id;
                DB::table('menus')->insert([
                    [
                        'is_header' => 0,
                        'title' => 'Apply Leave',
                        'href' => 'applyleave',
                        'parent_id' => $parentid,
                        'seq' => 1,
                        'icon' => '',
                        'slug' => 'apply_leave',
                    ],
                    [
                        'is_header' => 0,
                        'title' => 'Leave History',
                        'href' => 'leavehistory',
                        'parent_id' => $parentid,
                        'seq' => 2,
                        'icon' => '',
                        'slug' => 'leave_history',
                    ],
                    [
                        'is_header' => 0,
                        'title' => 'Leave Calender',
                        'href' => 'leave_calender',
                        'parent_id' => $parentid,
                        'seq' => 3,
                        'icon' => '',
                        'slug' => 'leave_calender',
                    ],
                    [
                        'is_header' => 0,
                        'title' => 'Leave Approval',
                        'href' => 'leave_approval',
                        'parent_id' => $parentid,
                        'seq' => 4,
                        'icon' => '',
                        'slug' => 'leave_approval',
                    ],
                ]);
        }
    }
}
