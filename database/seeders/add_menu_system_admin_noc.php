<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_menu_system_admin_noc extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parent_id = DB::table('menus')
        ->select('id')
        ->where('title', '=', 'Exit Interview')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parent_id = str_replace($quotes, '', $parent_id);

    DB::table('menus')->insert([
        [
            'is_header' => 0,
            'title' => 'System Admin NOC',
            'href' => 'system_admin_noc',
            'parent_id' => $parent_id,
            'seq' => 3,
            'icon' => '',
            'slug' => 'system_admin_noc',
        ],
    ]);
    }
}
