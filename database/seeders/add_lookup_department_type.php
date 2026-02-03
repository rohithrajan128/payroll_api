<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_lookup_department_type extends Seeder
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
                'shortname' => 'DEPARTMENT',
                'longname' => 'DEPARTMENT',
                'seq' => 10,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'department',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'DEPARTMENT')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'Development',
                'longname' => 'Development',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'development',
            ],
            [
                'shortname' => 'Admin',
                'longname' => 'Admin',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'admin',
            ],
            [
                'shortname' => 'Human Resource Management.',
                'longname' => 'Human Resource Management.',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'human-resource-management',
            ],
            [
                'shortname' => 'System Administration',
                'longname' => 'System Administration',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'system-admin',
            ],
            [
                'shortname' => 'Training',
                'longname' => 'Training',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'training',
            ],
            [
                'shortname' => 'Finance',
                'longname' => 'Finance',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'finance',
            ],
            [
                'shortname' => 'Sales & Marketing',
                'longname' => 'Sales & Marketing',
                'seq' => 7,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sales-marketing',
            ],
            [
                'shortname' => 'Research and Development',
                'longname' => 'Research and Development',
                'seq' => 8,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'research-development',
            ],
            [
                'shortname' => 'Quality Assurance',
                'longname' => 'Quality Assurance',
                'seq' => 9,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'quality-assurance',
            ],
            [
                'shortname' => 'Technical Support',
                'longname' => 'Technical Support',
                'seq' => 10,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'technical-support',
            ],

        ]);
    }
}
