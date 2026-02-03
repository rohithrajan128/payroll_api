<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class add_asset_type_category extends Seeder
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
                'shortname' => 'ASSET_TYPE_CATEGORY',
                'longname' => 'ASSET_TYPE_CATEGORY',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'asset_type_category',
            ],

        ]);

         $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'ASSET_TYPE_CATEGORY')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Hardware',
                'longname' => 'Hardware',
                'seq' => 14,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'Hardware',
            ],
            [
                'shortname' => 'Software',
                'longname' => 'Software',
                'seq' => 14,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'Software',
            ],
           
           
        ]);
    }
}
  
