<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_salutation_values_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'SALUTATION')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Mr',
                'longname' => 'Mr',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'mr',
            ],
            [
                'shortname' => 'Mrs',
                'longname' => 'Mrs',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'mrs',
            ],
            [
                'shortname' => 'Ms',
                'longname' => 'Ms',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'ms',
            ],

        ]);
    }
}
