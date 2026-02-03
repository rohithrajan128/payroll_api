<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_marital_status_leave extends Seeder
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
                'shortname' => 'LEAVE_MARITAL_STATUS',
                'longname' => 'LEAVE_MARITAL_STATUS',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'leavemaritalstatus',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'LEAVE_MARITAL_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'All',
                'longname' => 'All',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'all',
            ],
            [
                'shortname' => 'Single',
                'longname' => 'Single',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'single-1',
            ],
            [
                'shortname' => 'Married',
                'longname' => 'Married',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'married-1',
            ],
            [
                'shortname' => 'Divorced',
                'longname' => 'Divorced',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'divorced-1',
            ],
            [
                'shortname' => 'Widow',
                'longname' => 'Widow',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'widow-1',
            ],

        ]);
    }
}
