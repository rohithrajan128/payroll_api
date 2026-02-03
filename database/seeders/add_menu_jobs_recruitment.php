<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_menu_jobs_recruitment extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parentRecr = DB::table('menus')
        ->select('id')
        ->where('title', '=', 'Recruitment')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentidRecr = str_replace($quotes, '', $parentRecr);

    DB::table('menus')->insert([
        [
            'is_header' => 0,
            'title' => 'Jobs',
            'href' => 'jobs',
            'parent_id' => $parentidRecr,
            'seq' => 3,
            'icon' => '',
            'slug' => 'jobs',
        ],
    ]);
    }
}
