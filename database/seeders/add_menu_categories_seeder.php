<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_menu_categories_seeder extends Seeder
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
                    'title' => 'Categories',
                    'href' => 'categories',
                    'parent_id' => 0,
                    'seq' => 9,
                    'icon' => 'fa fa-list',
                    'slug' => 'category_name',
                ],
            ]);
        }
    }
}
