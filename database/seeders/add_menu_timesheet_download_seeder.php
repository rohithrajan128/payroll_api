<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;


class add_menu_timesheet_download_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parentid = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Timesheet')
            ->first(['id'])->id;
            DB::table('menus')->insert([
                [
                    'is_header' => 0,
                    'title' => 'Timesheet Download',
                    'href' => 'timesheet_download',
                    'parent_id' =>  $parentid,
                    'seq' => 1,
                    'icon' => '',
                    'slug' => 'timesheetdownload',
                ],

        ]);
    }
}
