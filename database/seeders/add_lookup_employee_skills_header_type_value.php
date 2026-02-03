<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_employee_skills_header_type_value extends Seeder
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
        ->where('shortname', '=', 'TECHNICAL_SKILLS_HEADER')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Web & Application Servers ',
            'longname' => 'Web & Application Servers ',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'web_application_server',
        ],
        [
            'shortname' => 'DBMS/RDBMS',
            'longname' => 'DBMS/RDBMS',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'dbms_rdbms',
        ],
        [
            'shortname' => 'Application Frameworks',
            'longname' => 'Application Frameworks',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'application_framework',
        ],
        [
            'shortname' => 'Frontend Tools',
            'longname' => 'Frontend Tools',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'frontend_tools',
        ],
        [
            'shortname' => 'Tools',
            'longname' => 'Tools',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'tools',
        ],
        [
            'shortname' => 'Languages/Methodologies',
            'longname' => 'Languages/Methodologies',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'languages_methodologies',
        ],
    ]);
    }
}
