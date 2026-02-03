<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_menu_home_for_hr extends Seeder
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
                'title' => 'Home',
                'href' => 'hrhome',
                'parent_id' => 0,
                'seq' => 20,
                'icon' => 'fa fa-home',
                'slug' => 'home-1',
            ],
            [
                'is_header' => 0,
                'title' => 'Performance Review Details',
                'href' => '#performancereviewdetails',
                'parent_id' => 0,
                'seq' => 21,
                'icon' => 'fa fa-file-text-o',
                'slug' => 'performancereviewdetails',
            ],
        ]);
        $parentPRD = DB::table('menus')
        ->select('id')
        ->where('title', '=', 'Performance Review Details')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentidPRD = str_replace($quotes, '', $parentPRD);

    DB::table('menus')->insert([
        [
            'is_header' => 0,
            'title' => 'Enable Employee',
            'href' => 'enableemployees',
            'parent_id' => $parentidPRD,
            'seq' => 1,
            'icon' => '',
            'slug' => 'enableemployees',
        ],
        [
            'is_header' => 0,
            'title' => 'Manager Review Details',
            'href' => 'managerreviewdetails',
            'parent_id' => $parentidPRD,
            'seq' => 2,
            'icon' => '',
            'slug' => 'managerreviewdetails',
        ],
    ]);

    }
}
