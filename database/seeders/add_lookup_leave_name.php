<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_leave_name extends Seeder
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
                'shortname' => 'LEAVE_NAME',
                'longname' => 'LEAVE_NAME',
                'seq' => 11,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'nationality',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'LEAVE_NAME')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Earned Leave',
                'longname' => 'Earned Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'earnedleave',
            ],
            [
                'shortname' => 'Casual Leave',
                'longname' => 'Casual Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'casualleave',
            ],
            [
                'shortname' => 'Sick Leave',
                'longname' => 'Sick Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sickleave',
            ],
            [
                'shortname' => 'Marriage Leave',
                'longname' => 'Marriage Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'marriageleave',
            ],
            [
                'shortname' => 'Maternity Leave',
                'longname' => 'Maternity Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'maternityleave',
            ],
            [
                'shortname' => 'Paternity Leave',
                'longname' => 'Paternity Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'paternityleave',
            ],
            [
                'shortname' => 'Bereavement Leave',
                'longname' => 'Bereavement Leave',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'breavementleave',
            ],
            [
                'shortname' => 'Loss of Pay',
                'longname' => 'Loss of Pay',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'lossofpay',
            ],
        ]);
    }
}
