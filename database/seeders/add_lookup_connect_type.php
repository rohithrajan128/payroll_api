<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_connect_type extends Seeder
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
                'shortname' => 'CONNECT_TYPE',
                'longname' => 'CONNECT_TYPE',
                'seq' => 33,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'connect_type',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'CONNECT_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);


        DB::table('lookups')->insert([
            [
                'shortname' => 'HR Consultancy',
                'longname' => 'HR Consultancy',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'HR_Consultancy',
            ],
            [
                'shortname' => 'Staffing Company',
                'longname' => 'Staffing Company',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'staffing_company',
            ],
            [
                'shortname' => 'Service Company',
                'longname' => 'Service Company',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'service_company',
            ],
        ]);
    }
}
