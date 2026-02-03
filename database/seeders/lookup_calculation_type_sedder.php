<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_calculation_type_sedder extends Seeder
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
                'shortname' => 'CALCULATION_TYPE',
                'longname' => 'CALCULATION_TYPE',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'calculation-type',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'CALCULATION_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Daily',
                'longname' => 'Daily',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'daily',
            ],
            [
                'shortname' => 'Quarterly',
                'longname' => 'Quarterly',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'quarterly',
            ],
            [
                'shortname' => 'Monthly',
                'longname' => 'Monthly',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'monthly',
            ],
            [
                'shortname' => 'Yearly',
                'longname' => 'Yearly',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'yearly',
            ],
           
        ]);
    }
}
