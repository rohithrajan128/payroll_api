<?php

namespace Database\Seeders;
use DB;

use Illuminate\Database\Seeder;

class add_menu_assetdetails_seeder extends Seeder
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
                'title' => 'Asset Details',
                'href' => 'assetdetails',
                'parent_id' => 0,
                'seq' => 13,
                'icon' => 'fa fa-cubes',
                'slug' => 'assetdetails',
            ],
        ]);
    }
}
