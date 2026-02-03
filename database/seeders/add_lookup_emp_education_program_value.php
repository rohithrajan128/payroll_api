<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_emp_education_program_value extends Seeder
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
        ->where('shortname', '=', 'PROGRAM')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'REGULAR',
            'longname' => 'REGULAR',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'regular',
        ],
        [
            'shortname' => 'CORRESPONDENCE',
            'longname' => 'CORRESPONDENCE',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'correspondence',
        ],
        [
            'shortname' => 'PART TIME',
            'longname' => 'PART TIME',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'part_time',
        ],
    ]);
    }
}
