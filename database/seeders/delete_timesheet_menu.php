<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class delete_timesheet_menu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $delete_timesheet = DB::table('menus')
        ->where('title', '=', 'Timesheet')->where('slug' , '=' , 'timesheet')->delete();
    }
}
