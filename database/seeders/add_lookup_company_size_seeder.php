<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_company_size_seeder extends Seeder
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
                'shortname' => 'COMPANY_SIZE',
                'longname' => 'COMPANY_SIZE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'company_size_lu',
            ],
        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'COMPANY_SIZE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('lookups')->insert([
            [
                'shortname' => '1-50',
                'longname' => '1-50',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'value150',
            ],
            [
                'shortname' => '51-250',
                'longname' => '51-250',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'value51250',
            ],
            [
                'shortname' => '251-500',
                'longname' => '251-500',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'value251500',
            ],
            [
                'shortname' => '501-5000',
                'longname' => '501-5000',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'value5015000',
            ],
            [
                'shortname' => '>5000',
                'longname' => '>5000',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'valueg5000',
            ]
        ]);
    }
}
