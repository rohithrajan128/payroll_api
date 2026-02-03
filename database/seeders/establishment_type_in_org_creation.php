<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class establishment_type_in_org_creation extends Seeder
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
            'shortname' => 'ESTABLISHMENT_TYPE',
            'longname' => 'ESTABLISHMENT_TYPE',
            'seq' => 1,
            'parent_id' => 0,
            'icon' => '',
            'slug' => 'establishment_type',
        ]]); //

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'ESTABLISHMENT_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
           
            [
                'shortname' => 'Private Limited Company',
                'longname' => 'Private Limited Company',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'private_limited_company',
            ],
            [
                'shortname' => 'Partnerships',
                'longname' => 'Partnerships',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'partnerships',
            ],
            [
                'shortname' => 'LLP Registration',
                'longname' => 'LLP Registration',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'llp_registration',
            ],
            [
                'shortname' => 'Sole Proprietorship',
                'longname' => 'Sole Proprietorship',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sole_proprietorship',
            ],
            [
                'shortname' => 'Section 8 Company (NGO)',
                'longname' => 'Section 8 Company (NGO)',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'section_8_company',
            ],
        ]);

    }
}
