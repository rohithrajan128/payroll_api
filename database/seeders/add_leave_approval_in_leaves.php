<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_leave_approval_in_leaves extends Seeder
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
            // [
            //     'is_header' => 0,
            //     'title' => 'Leave Approval',
            //     'href' => 'leave_approval',
            //     'parent_id' => $parentidLeave,
            //     'seq' => 5,
            //     'icon' => '',
            //     'slug' => 'leave_approval',
            // ],
           
        ]);
    }
}
