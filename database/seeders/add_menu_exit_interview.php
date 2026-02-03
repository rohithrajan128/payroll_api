<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Log;

class add_menu_exit_interview extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Exit Interview',
                'href' => 'exit_inteview#',
                'parent_id' => 0,
                'seq' => 10,
                'icon' => 'fa fa-sign-out',
                'slug' => 'exit_inteview',
            ],
        ]);
    
        $parent_id = DB::table('menus')
            ->select('id')
            ->where('slug', '=', 'exit_inteview')
            ->value('id');
        // $quotes = ['[', ']'];
        // $parent_id =$parent_id;
        Log::info($parent_id);
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'NOC',
                'href' => 'exit_noc',
                'parent_id' => $parent_id,
                'seq' => 1,
                'icon' => '',
                'slug' => 'exit_noc',
            ],
            [
                'is_header' => 0,
                'title' => 'Exit Interview Form',
                'href' => 'exit_interview_form',
                'parent_id' => $parent_id,
                'seq' => 2,
                'icon' => '',
                'slug' => 'exit_interview_form',
            ],
        ]);
    }
}
