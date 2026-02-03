<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_menu_setup extends Seeder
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
                'title' => 'Setup',
                'href' => 'setup#',
                'parent_id' => 0,
                'seq' => 10,
                'icon' => 'fa fa-cogs',
                'slug' => 'ssetup',
            ],
        ]);
        $parent_id = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Setup')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parent_id_setup = str_replace($quotes, '', $parent_id);

        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Holiday',
                'href' => 'holiday',
                'parent_id' => $parent_id_setup,
                'seq' => 1,
                'icon' => '',
                'slug' => 'holiday',
            ],
            [
                'is_header' => 0,
                'title' => 'Location',
                'href' => 'location',
                'parent_id' => $parent_id_setup,
                'seq' => 1,
                'icon' => '',
                'slug' => 'location',
            ],
            [
                'is_header' => 0,
                'title' => 'Organisation',
                'href' => 'organisation',
                'parent_id' => $parent_id_setup,
                'seq' => 2,
                'icon' => '',
                'slug' => 'organisation',
            ],
            [
                'is_header' => 0,
                'title' => 'Employee Type',
                'href' => 'employee_number',
                'parent_id' => $parent_id_setup,
                'seq' => 3,
                'icon' => '',
                'slug' => 'employee-type',
            ],
            [
                'is_header' => 0,
                'title' => 'Level',
                'href' => 'level',
                'parent_id' => $parent_id_setup,
                'seq' => 4,
                'icon' => '',
                'slug' => 'level',
            ],

        ]);
    }
}
