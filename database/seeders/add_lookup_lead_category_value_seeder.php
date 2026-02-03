<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_lead_category_value_seeder extends Seeder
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
            ->where('shortname', '=', 'LEAD_CATEGORY')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Cold',
                'longname' => 'Cold Lead',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'cold_lead',
            ],
            [
                'shortname' => 'Hot',
                'longname' => 'Hot Lead',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hot_lead',
            ],
            [
                'shortname' => 'IQL',
                'longname' => 'Information Qualified Lead (IQL)',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'iql',
            ],
            [
                'shortname' => 'Warm',
                'longname' => 'Warm Lead',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'warm_lead',
            ],
        ]);
    }
}
