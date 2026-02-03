<?php

namespace Database\Seeders;
use DB;

use Illuminate\Database\Seeder;

class add_menu_asset_categories extends Seeder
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
                'title' => 'Asset Categories',
                'href' => 'assetcategories',
                'parent_id' => 0,
                'seq' => 14,
                'icon' => 'fa fa-tasks',
                'slug' => 'assetcategories',
            ],
        ]);
    }
}
