<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_menu_leave_setup extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parentLeave = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Leave Setup')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentidLeave = str_replace($quotes, '', $parentLeave);

        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Leave Master',
                'href' => 'leavemaster',
                'parent_id' => $parentidLeave,
                'seq' => 1,
                'icon' => '',
                'slug' => 'leavemaster',
            ],
            [
                'is_header' => 0,
                'title' => 'Leave Calculation SetUp',
                'href' => 'leave_calculation',
                'parent_id' => $parentidLeave,
                'seq' => 2,
                'icon' => '',
                'slug' => 'leave-calculation-setup',
            ],
        ]);
    }
}
