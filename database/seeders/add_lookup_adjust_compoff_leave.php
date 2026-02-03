<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Seeder;

class add_lookup_adjust_compoff_leave extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lookups')->insert([
            [
                'shortname' => 'ADJUST_COMPOFF_LEAVE',
                'longname' => 'ADJUST_COMPOFF_LEAVE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'adjust_compoff_leave',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'ADJUST_COMPOFF_LEAVE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'Adjust leave',
                'longname' => 'Adjust leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'adjust_leave',
            ],
            [
                'shortname' => 'Redeem',
                'longname' => 'Redeem',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'redeem',
            ]
        ]);
    }
}
