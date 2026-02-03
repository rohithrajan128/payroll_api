<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_rating_type_value extends Seeder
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
        ->where('shortname', '=', 'RATING_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Beginner',
            'longname' => 'Beginner',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'beginner',
        ],
        [
            'shortname' => 'Intermediate',
            'longname' => 'Intermediate',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'intermediate',
        ],
        [
            'shortname' => 'Advanced',
            'longname' => 'Advanced',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'advanced',
        ],
    ]);
    }
}
