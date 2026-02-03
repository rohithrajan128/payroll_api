<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_doctype_lookup_seeder extends Seeder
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
                'shortname' => 'DOCTYPE',
                'longname' => 'DOCTYPE',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'doctype',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'DOCTYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Passport',
                'longname' => 'Passport',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'passport',
            ],
            [
                'shortname' => 'Aadhar Card',
                'longname' => 'Aadhar Card',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'aadharcard',
            ],
            [
                'shortname' => 'PAN',
                'longname' => 'PAN',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'pan',
            ],
            [
                'shortname' => 'Driving License',
                'longname' => 'Driving License',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'drivinglicense',
            ],
        ]);
    }
}
