<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_rating_type extends Seeder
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
                'shortname' => 'RATING_TYPE',
                'longname' => 'RATING_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'rating_type'
            ],
        ]);
    }
}
