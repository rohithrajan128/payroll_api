<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_menu_financial_year extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parentLeave = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Leave Setup')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentidLeave = str_replace($quotes, '', $parentLeave);
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Financial year',
                'href' => 'financial_year',
                'parent_id' => $parentidLeave,
                'seq' => 1,
                'icon' => '',
                'slug' => 'financial_year',
            ],
        ]);
    }
}
