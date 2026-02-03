<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_menu_remaining_dashboards extends Seeder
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
                'title' => 'Search',
                'href' => 'searchemployee',
                'parent_id' => 0,
                'seq' => 15,
                'icon' => 'fa fa-search',
                'slug' => 'search',
            ],
            [
                'is_header' => 0,
                'title' => 'Leave Setup',
                'href' => '#leave',
                'parent_id' => 0,
                'seq' => 16,
                'icon' => 'fa fa-telegram',
                'slug' => 'Leave',
            ],
            [
                'is_header' => 0,
                'title' => 'Comp Off',
                'href' => '#compoff',
                'parent_id' => 0,
                'seq' => 17,
                'icon' => 'fa fa-child',
                'slug' => 'comp_off',
            ],
            [
                'is_header' => 0,
                'title' => 'HR Policies',
                'href' => 'hr_policies',
                'parent_id' => 0,
                'seq' => 18,
                'icon' => 'fa fa-calendar',
                'slug' => 'hr_policies',
            ],
            [
                'is_header' => 0,
                'title' => 'Performance Review',
                'href' => '#performancereview',
                'parent_id' => 0,
                'seq' => 19,
                'icon' => 'fa fa-archive',
                'slug' => 'performance_review',
            ],

        ]);

        $parentLeave = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Leave Setup')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentidLeave = str_replace($quotes, '', $parentLeave);

        DB::table('menus')->insert([
          
            [
                'is_header' => 0,
                'title' => 'Comp Off',
                'href' => 'comp_off',
                'parent_id' => 0,
                'seq' => 2,
                'icon' => '',
                'slug' => 'comp_off',
            ],

        ]);

        $parentPR = DB::table('menus')
        ->select('id')
        ->where('title', '=', 'Performance Review')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentidPR = str_replace($quotes, '', $parentPR);

    DB::table('menus')->insert([
        [
            'is_header' => 0,
            'title' => 'Performance Review Form',
            'href' => 'performance_review',
            'parent_id' => $parentidPR,
            'seq' => 1,
            'icon' => '',
            'slug' => 'performance_review_form',
        ],
    ]);
    }
}
