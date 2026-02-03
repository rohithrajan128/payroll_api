<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use Log;

class add_lead_child_menus extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parentid = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Leads')
            ->value('id');

        Menu::where('parent_id', $parentid)->delete();
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Dashboard',
                'href' => 'leads_dashboard',
                'parent_id' => $parentid,
                'seq' => 1,
                'icon' => '',
                'slug' => 'lead_details',
            ],
            [
                'is_header' => 0,
                'title' => 'Leads',
                'href' => 'leads',
                'parent_id' => $parentid,
                'seq' => 2,
                'icon' => '',
                'slug' => 'lead_dashboard',
            ],

        ]);
    }
}
