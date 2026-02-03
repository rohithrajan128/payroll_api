<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_lookup_job_status extends Seeder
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
                'shortname' => 'JOB_STATUS',
                'longname' => 'JOB_STATUS',
                'seq' => 40,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'job_status',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'JOB_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Active',
                'longname' => 'Active',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'active',
            ],
            [
                'shortname' => 'Paused',
                'longname' => 'Paused',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'paused',
            ],
            [
                'shortname' => 'InActive',
                'longname' => 'InActive',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'inActive',
            ],
        ]);
    }
}
