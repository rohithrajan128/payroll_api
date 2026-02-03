<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_current_address_seeder_in_address_type extends Seeder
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
            'shortname' => 'Current',
            'longname' => 'Current',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'current',
        ],
    ]);
    }
}
