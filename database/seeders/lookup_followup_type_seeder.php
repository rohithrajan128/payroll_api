<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_followup_type_seeder extends Seeder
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
                'shortname' => 'FOLLOWUP_TYPE',
                'longname' => 'FOLLOWUP_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'followup_type',
            ]]);

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'FOLLOWUP_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Phone',
                'longname' => 'Phone',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'phone_lu',
            ],
            [
                'shortname' => 'Direct',
                'longname' => 'Direct',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'direct_lu',
            ],
            [
                'shortname' => 'Email',
                'longname' => 'Email',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'email_lu',
            ],

            [
                'shortname' => 'Social Media',
                'longname' => 'Social Media',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'social_media_lu',
            ],

        ]);
    }
}
