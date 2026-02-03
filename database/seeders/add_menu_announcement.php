<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_menu_announcement extends Seeder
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
                'title' => 'Announcements',
                'href' => 'announcements',
                'parent_id' => 0,
                'seq' => 1,
                'icon' => 'fa fa-tachometer',
                'slug' => 'announcements',
            ],
        ]);

    }
}
