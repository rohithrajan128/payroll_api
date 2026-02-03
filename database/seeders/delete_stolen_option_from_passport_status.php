<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class delete_stolen_option_from_passport_status extends Seeder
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
            ->where('shortname', '=', 'PASSPORT_DOCUMENT_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->where('parent_id',$parentid)->where('shortname','Stolen')->delete();
    }
}
