<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_field_types_in_questions extends Seeder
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
                'shortname' => 'FIELD_TYPE',
                'longname' => 'FIELD_TYPE',
                'seq' => 25,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'field_type',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'FIELD_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'TEXTFIELD',
                'longname' => 'TEXT FIELD',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'text_field',
            ],
            [
                'shortname' => 'TEXTAREA',
                'longname' => 'TEXT AREA',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'text_area',
            ],
            [
                'shortname' => 'LOV',
                'longname' => 'LOV',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'lov',
            ],
            [
                'shortname' => 'AUTOCOMPLETE',
                'longname' => 'AUTOCOMPLETE',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'autocomplete',
            ],
            [
                'shortname' => 'RADIO BUTTON',
                'longname' => 'RADIO BUTTON',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'radio_button',
            ],
            [
                'shortname' => 'CHECKBOX',
                'longname' => 'CHECKBOX',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'checkbox',
            ],
            [
                'shortname' => 'RANGESLIDER',
                'longname' => 'RANGESLIDER',
                'seq' => 7,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'rangeslider',
            ],
           
        ]);
    }
}
