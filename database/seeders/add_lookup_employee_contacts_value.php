<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_employee_contacts_value extends Seeder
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
        ->where('shortname', '=', 'EMPLOYEE_CONTACT')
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
            'shortname' => 'Phone',
            'longname' => 'Phone',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'phone',
        ],
        [
            'shortname' => 'Skype ID',
            'longname' => 'Skype ID',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'skype_id',
        ],
    ]);
    }
}
