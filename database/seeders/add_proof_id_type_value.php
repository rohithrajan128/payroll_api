<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_proof_id_type_value extends Seeder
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
                'shortname' => 'PROOF_TYPE',
                'longname' => 'PROOF_TYPE',
                'seq' => 17,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'proof_type',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'PROOF_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Id Proof',
                'longname' => 'Id Proof',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'id-proof',
            ],
            [
                'shortname' => 'Address Proof',
                'longname' => 'Address Proof',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'address-proof',
            ],
           
        ]);
    }
}
