<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_reason_for_releaving extends Seeder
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
                'shortname' => 'REASON_FOR_RELEIVING',
                'longname' => 'REASON_FOR_RELEIVING',
                'seq' => 25,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'reason_for_releiving',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'REASON_FOR_RELEIVING')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Resigned',
                'longname' => 'Resigned',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'resigned',
            ],
            [
                'shortname' => 'Terminated',
                'longname' => 'Terminated',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'terminated',
            ],
            [
                'shortname' => 'Retirment',
                'longname' => 'Retirment',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'retirment',
            ],
            [
                'shortname' => 'Layoff',
                'longname' => 'Layoff',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'layoff',
            ],
            [
                'shortname' => 'Death of Employee',
                'longname' => 'Death of Employee',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'death_of_employee',
            ],
            [
                'shortname' => 'Employment Type Change',
                'longname' => 'Employment Type Change',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'employment_type_change',
            ],
           
        ]);
    }
}
