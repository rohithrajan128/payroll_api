<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_menu_projects extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        {
            DB::table('menus')->insert([
                [
                    'is_header' => 0,
                    'title' => 'Projects',
                    'href' => 'projects',
                    'parent_id' => 0,
                    'seq' => 8,
                    'icon' => 'fa fa-briefcase',
                    'slug' => 'projects',
                ],
            ]);
        }
    }
}
