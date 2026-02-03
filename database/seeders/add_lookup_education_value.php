<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_education_value extends Seeder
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
        ->where('shortname', '=', 'EDUCATION_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'High School',
            'longname' => 'High School',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'highschool',
        ],
        [
            'shortname' => 'Higher Secondary',
            'longname' => 'Higher Secondary',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'highersecondary',
        ],
        [
            'shortname' => 'Under Graduation',
            'longname' => 'Under Graduation',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'undergraduation',
        ],
        [
            'shortname' => 'Post Graduation',
            'longname' => 'Post Graduation',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'postgraduation',
        ],
    
    ]);
    }
}
