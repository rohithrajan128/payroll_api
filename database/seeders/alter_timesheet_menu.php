<?php

namespace Database\Seeders;
use Log;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class alter_timesheet_menu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    { 
    //    $parent_value = Menu::insert([
    //         [
    //             'is_header' => 0,
    //             'title' => 'Timesheet',
    //             'href' => 'timesheets',
    //             'parent_id' => 0,
    //             'seq' => 4,
    //             'icon' => 'fa fa-calendar-plus-o',
    //             'slug' => 'timesheet',
    //         ],
    //     ]);

    $parent_id = Menu::where('title' , 'Projects')->where('slug' , 'projects')->value('id');     
   $TimesheetChildCreate = Menu::insert([
        [
            'is_header' => 0,
            'title' => 'Timesheet',
            'href' => 'timesheet',
            'parent_id' =>  $parent_id,
            'seq' => 1,
            'icon' => '',
            'slug' => 'timesheet-1',
        ],
        [
            'is_header' => 0,
            'title' => 'Timesheet Approval',
            'href' => 'timesheet_approval',
            'parent_id' => $parent_id,
            'seq' => 2,
            'icon' => '',
            'slug' => 'timesheet-approval',
        ],
    ]);
    }
}
