<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_languages_known_lookup extends Seeder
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
                'shortname' => 'LANGUAGE_KNOWN',
                'longname' => 'LANGUAGE_KNOWN',
                'seq' => 20,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'language_known',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'LANGUAGE_KNOWN')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'English',
                'longname' => 'English',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'english',
            ],
            [
                'shortname' => 'Hindi',
                'longname' => 'Hindi',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hindi',
            ],
            [
                'shortname' => 'Malayalam',
                'longname' => 'Malayalam',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'malayalam',
            ],
            [
                'shortname' => 'Kannada',
                'longname' => 'Kannada',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'kannada',
            ],
            [
                'shortname' => 'Telungu',
                'longname' => 'Telungu',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'telungu',
            ],
            [
                'shortname' => 'Tamil',
                'longname' => 'Tamil',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'tamil',
            ],

        ]);
    }
}
