<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_job_history_type_value extends Seeder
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
        ->where('shortname', '=', 'EMPLOYEE_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Full Time',
            'longname' => 'Full Time',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'full_time',
        ],
        [
            'shortname' => 'Part Time',
            'longname' => 'Part Time',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'part_time',
        ],
        [
            'shortname' => 'Fixed-term Contract',
            'longname' => 'Fixed-term Contract',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'fixed_term_contract',
        ],
        [
            'shortname' => 'Apprenticeship',
            'longname' => 'Apprenticeship',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'apprenticeship',
        ],    
        [
            'shortname' => 'Internship',
            'longname' => 'Internship',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'internship',
        ],
    ]);
    }
}
