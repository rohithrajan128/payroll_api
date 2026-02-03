<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_serialised_item__value_seeder extends Seeder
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
                'shortname' => 'SERIALISED_ITEM',
                'longname' => 'SERIALISED_ITEM',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'serialised_item',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'SERIALISED_ITEM')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Yes',
                'longname' => 'Yes',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'yes',
            ],
            [
                'shortname' => 'No',
                'longname' => 'No',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'no',
            ],
        
           
        ]);
    }
}
