<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_lookup_job_portal extends Seeder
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
                'shortname' => 'JOB_PORTAL',
                'longname' => 'JOB_PORTAL',
                'seq' => 40,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'job_portal',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'JOB_PORTAL')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'Naukri',
                'longname' => 'Naukri',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'naukri',
            ],
            [
                'shortname' => 'Indeed',
                'longname' => 'Indeed',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'indeed',
            ],
            [
                'shortname' => 'Monster',
                'longname' => 'Monster',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'monster',
            ],
        ]);
    }
}
