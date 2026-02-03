<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_asset_type_value_seeder extends Seeder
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
                'shortname' => 'ASSET_TYPE',
                'longname' => 'ASSET_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'asset_type',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'ASSET_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Asset',
                'longname' => 'Asset',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'asset',
            ],
            [
                'shortname' => 'Consumable',
                'longname' => 'Consumable',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'consumable',
            ],
           
           
        ]);
    }
}
