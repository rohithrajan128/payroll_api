<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_nationality_type extends Seeder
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
                'shortname' => 'NATIONALITY',
                'longname' => 'NATIONALITY',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'nationality',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'NATIONALITY')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Indian',
                'longname' => 'Indian',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'indian',
            ],
           
        ]);
    }
}
