<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Log;

class add_lookup_confirmation_emp extends Seeder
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
                'shortname' => 'DATE_CONFIRMATION',
                'longname' => 'DATE_CONFIRMATION',
                'seq' => 13,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'date-confirmation',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'DATE_CONFIRMATION')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);


        DB::table('lookups')->insert([
            [
                'shortname' => 'Date of Joining',
                'longname' => 'Date of Joining',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'date-of-joining',
            ],
            [
                'shortname' => 'Date of Confirmation',
                'longname' => 'Date of Confirmation',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'date-of-confirmation',
            ],
        ]);
    }
}
