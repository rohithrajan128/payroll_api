<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_address_type_value extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'ADDRESS_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Permanent',
            'longname' => 'Permanent',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'permanent',
        ],
        [
            'shortname' => 'Correspondence',
            'longname' => 'Correspondence',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'correspondence',
        ],
    ]);
    }
}
