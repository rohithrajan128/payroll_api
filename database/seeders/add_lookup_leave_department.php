<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_lookup_leave_department extends Seeder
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
                'shortname' => 'LEAVE_DEPARTMENT',
                'longname' => 'LEAVE_DEPARTMENT',
                'seq' => 10,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'department-1',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'LEAVE_DEPARTMENT')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        
        DB::table('lookups')->insert([
            [
                'shortname' => 'All',
                'longname' => 'ALL',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'ALL-1',
            ],
            [
                'shortname' => 'Development',
                'longname' => 'Development',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'development-1',
            ],
            [
                'shortname' => 'Admin',
                'longname' => 'Admin',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'admin-1',
            ],
            [
                'shortname' => 'Human Resource Management.',
                'longname' => 'Human Resource Management.',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'human-resource-management-1',
            ],
            [
                'shortname' => 'System Administration',
                'longname' => 'System Administration',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'system-admin-1',
            ],
            [
                'shortname' => 'Training',
                'longname' => 'Training',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'training-1',
            ],
            [
                'shortname' => 'Finance',
                'longname' => 'Finance',
                'seq' => 7,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'finance-1',
            ],
            [
                'shortname' => 'Sales & Marketing',
                'longname' => 'Sales & Marketing',
                'seq' => 8,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sales-marketing-1',
            ],
            [
                'shortname' => 'Research and Development',
                'longname' => 'Research and Development',
                'seq' => 9,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'research-development-1',
            ],
            [
                'shortname' => 'Quality Assurance',
                'longname' => 'Quality Assurance',
                'seq' => 10,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'quality-assurance-1',
            ],
            [
                'shortname' => 'Technical Support',
                'longname' => 'Technical Support',
                'seq' => 11,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'technical-support-1',
            ],

        ]);
    }
}
