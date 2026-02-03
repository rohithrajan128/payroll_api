<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_menu_leads extends Seeder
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
                'title' => 'Leads',
                'href' => '#leads',
                'parent_id' => 0,
                'seq' => 10,
                'icon' => 'fa fa-users',
                'slug' => 'leads',
            ],
        ]);

        $parentmenu = DB::table('menus')
        ->select('id')
        ->where('title', '=', 'Leads')
        ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parentmenu);

        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Leads',
                'href' => 'leadsreport',
                'parent_id' => $parentid,
                'seq' => 1,
                'icon' => '',
                'slug' => 'enableemployees',
            ],
        ]);

    }
}
