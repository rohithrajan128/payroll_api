<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_menu_designation extends Seeder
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
        ->where('title', '=', 'Setup')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parent_id_setup = str_replace($quotes, '', $parent_id);

    DB::table('menus')->insert([
        [
            'is_header' => 0,
            'title' => 'Designation',
            'href' => 'designation',
            'parent_id' => $parent_id_setup,
            'seq' => 6,
            'icon' => '',
            'slug' => 'designation',
        ],
    ]);
    }
}
