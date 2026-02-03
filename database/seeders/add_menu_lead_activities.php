<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_menu_lead_activities extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menus')
        ->where('title','=','Leads')
        ->where('href','=','#leads')
        ->update(['is_header' => 1]);

        $parent_id = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Leads')
            ->where('is_header', '=', 1)
            ->value('id');

        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Activities',
                'href' => 'lead_activities',
                'parent_id' => $parent_id,
                'seq' => 3,
                'icon' => '',
                'slug' => 'lead_activities_menu',
            ],
        ]);
    }
}
