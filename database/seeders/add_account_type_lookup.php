<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_account_type_lookup extends Seeder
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
                'shortname' => 'ACCOUNT_TYPE',
                'longname' => 'ACCOUNT_TYPE',
                'seq' => 16,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'accounttype',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'ACCOUNT_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Current Account',
                'longname' => 'Current Account',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'currentaccount',
            ],
            [
                'shortname' => 'Saving Account',
                'longname' => 'Saving Account',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'savingaccount',
            ],
            [
                'shortname' => 'Salary Account',
                'longname' => 'Salary Account',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'salaryaccount',
            ],
            [
                'shortname' => 'Credit Account',
                'longname' => 'Credit Account',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'creditaccount',
            ],
        ]);
    }
}
