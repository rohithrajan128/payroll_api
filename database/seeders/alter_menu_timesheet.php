<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class alter_menu_timesheet extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Menu::where('title', 'Timesheet')->delete();
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Timesheet',
                'href' => '',
                'parent_id' => 0,
                'seq' => 4,
                'icon' => 'fa fa-calendar-plus-o',
                'slug' => 'timesheet',
            ],
        ]);
        $parentid = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Timesheet')
            ->first(['id'])->id;
            DB::table('menus')->insert([
                [
                    'is_header' => 0,
                    'title' => 'Timesheet',
                    'href' => 'timesheet',
                    'parent_id' =>  $parentid,
                    'seq' => 1,
                    'icon' => '',
                    'slug' => 'timesheet-1',
                ],
                [
                    'is_header' => 0,
                    'title' => 'Timesheet Approval',
                    'href' => 'timesheet_approval',
                    'parent_id' =>  $parentid,
                    'seq' => 2,
                    'icon' => '',
                    'slug' => 'timesheet-approval',
                ],
            ]);
    }
}
