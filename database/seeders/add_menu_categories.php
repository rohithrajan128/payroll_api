<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class add_menu_categories extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $locale = DB::table('menus')
        ->select('id')
        ->where('title', '=', 'Assets')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $locale);
    DB::table('menus')->insert([
        [
            'is_header' => 0,
            'title' => 'Categories',
            'href' => 'categories',
            'parent_id' => $parentid,
            'seq' => 1,
            'icon' => '',
            'slug' => 'categories',
        ],
    ]);
    }
}
