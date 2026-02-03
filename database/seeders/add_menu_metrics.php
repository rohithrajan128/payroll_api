<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_menu_metrics extends Seeder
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
                'title' => 'Metric',
                'href' => 'metric',
                'parent_id' => 0,
                'seq' => 12,
                'icon' => 'fa fa-bar-chart',
                'slug' => 'metric',
            ],
        ]);
    }
}