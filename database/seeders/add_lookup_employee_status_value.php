<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_employee_status_value extends Seeder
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
        ->where('shortname', '=', 'EMPLOYEE_STATUS')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Probation',
            'longname' => 'Probation',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'probation',
        ],
        [
            'shortname' => 'Permanent',
            'longname' => 'Permanent',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'permanent',
        ],
    ]);
    }
}
