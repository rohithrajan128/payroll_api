<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class add_lookup_candidate_source extends Seeder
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
                'shortname' => 'CANDIDATE_SOURCE',
                'longname' => 'CANDIDATE_SOURCE',
                'seq' => 40,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'candidate_source',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'CANDIDATE_SOURCE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => 'Social Media',
                'longname' => 'Social Media',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'social_media',
            ],
            [
                'shortname' => 'Referal',
                'longname' => 'Referal',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'referal',
            ],
            [
                'shortname' => 'Vendor',
                'longname' => 'Vendor',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'vendor',
            ],
            [
                'shortname' => 'Job Portal',
                'longname' => 'Job Portal',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'job_portal',
            ],
        ]);

    }
}
