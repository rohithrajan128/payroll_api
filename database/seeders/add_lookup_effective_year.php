<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_effective_year extends Seeder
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
                'shortname' => 'EFFECTIVE_YEAR',
                'longname' => 'EFFECTIVE_YEAR',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'effective-year',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'EFFECTIVE_YEAR')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

          
        DB::table('lookups')->insert([
            [
                'shortname' => 'Year(s)',
                'longname' => 'Year(s)',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'years',
            ],
            [
                'shortname' => 'Month(s)',
                'longname' => 'Month(s)',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'months',
            ],
            [
                'shortname' => 'Day(s)',
                'longname' => 'Day(s)',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'days',
            ],
        ]);
    }
}
