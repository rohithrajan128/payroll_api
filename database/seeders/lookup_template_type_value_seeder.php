<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_template_type_value_seeder extends Seeder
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
            ->where('shortname', '=', 'TEMPLATE_TYPE')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Email',
                'longname' => 'Email',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'email',
            ],
            [
                'shortname' => 'SMS/Notification',
                'longname' => 'SMS/Notification',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'smsnotification',
            ],

        ]);
    }
}
