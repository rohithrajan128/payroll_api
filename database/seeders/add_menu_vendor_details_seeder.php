<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_menu_vendor_details_seeder extends Seeder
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
                'title' => 'Vendor Details',
                'href' => 'vendordetails',
                'parent_id' => 0,
                'seq' => 11,
                'icon' => 'fa fa-address-card',
                'slug' => 'vendordetails',
            ],
        ]);
    }
}
