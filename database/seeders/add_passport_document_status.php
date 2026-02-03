<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_passport_document_status extends Seeder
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
                'shortname' => 'PASSPORT_DOCUMENT_STATUS',
                'longname' => 'PASSPORT_DOCUMENT_STATUS',
                'seq' => 21,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'passport_doc_status',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'PASSPORT_DOCUMENT_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'In Possession',
                'longname' => 'In Possession',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'in_possession',
            ],
            [
                'shortname' => 'Lost',
                'longname' => 'Lost',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'lost',
            ],
            [
                'shortname' => 'Stolen',
                'longname' => 'Stolen',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'stolen',
            ],
           
        ]);
    }
}
