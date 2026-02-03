<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class update_menu_seeders extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Menu::where('title', 'Assets')->delete();
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Assets',
                'href' => '#assets',
                'parent_id' => 0,
                'seq' => 7,
                'icon' => 'fa fa-tasks',
                'slug' => 'assets',
            ],
        ]);
        $parentid = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Assets')
            ->first(['id'])->id;
        $updated_details = Menu::whereIn('title', ['Vendor Details', 'Metric', 'Asset Categories', 'Asset Details'])->update(['parent_id' => $parentid, 'icon' => null]);
    }
}
