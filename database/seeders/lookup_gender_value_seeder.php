<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_gender_value_seeder extends Seeder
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
            ->where('shortname', '=', 'GENDER')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Male',
                'longname' => 'Male',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'male',
            ],
            [
                'shortname' => 'Female',
                'longname' => 'Female',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'female',
            ],
            [
                'shortname' => 'Others',
                'longname' => 'Others',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'others',
            ],

        ]);
    }
}
