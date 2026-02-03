<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_designation_type extends Seeder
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
                'shortname' => 'DESIGNATION',
                'longname' => 'DESIGNATION',
                'seq' => 10,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'designation',
            ],

        ]);
        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'DESIGNATION')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Software Engineer - Trainee',
                'longname' => 'Software Engineer - Trainee',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'software-engineer',
            ],
            [
                'shortname' => 'Associate Consultant',
                'longname' => 'Associate Consultant',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'associate-onsultant',
            ],
            [
                'shortname' => 'Technical Consultant',
                'longname' => 'Technical Consultant',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'technical-consultant',
            ],
            [
                'shortname' => 'Project Lead',
                'longname' => 'Project Lead',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'project-lead',
            ],
            [
                'shortname' => 'Team Lead',
                'longname' => 'Team Lead',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'team-lead',
            ],
            [
                'shortname' => 'Project Manager',
                'longname' => 'Project Manager',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'project-manager',
            ],
            [
                'shortname' => 'Senior Technical Manager',
                'longname' => 'Senior Technical Manager',
                'seq' => 7,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'semior-technical-manager',
            ],
            [
                'shortname' => 'Director',
                'longname' => 'Director',
                'seq' => 8,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'director',
            ],
            [
                'shortname' => 'Associate Project Manager',
                'longname' => 'Associate Project Manager',
                'seq' => 9,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'associate-project-manager',
            ],
            [
                'shortname' => 'Associate Manager',
                'longname' => 'Associate Manager',
                'seq' => 10,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'associate-manager',
            ],
            [
                'shortname' => 'Project Architect',
                'longname' => 'Project Architect',
                'seq' => 11,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'project-architect',
            ],
            [
                'shortname' => 'HR Generalist',
                'longname' => 'HR Generalist',
                'seq' => 12,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hr-generalist',
            ],
            [
                'shortname' => 'HR Executive',
                'longname' => 'HR Executive',
                'seq' => 13,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hr-executive',
            ],
            [
                'shortname' => 'Senior Technical Consultant',
                'longname' => 'Senior Technical Consultant',
                'seq' => 14,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'senior-technical-consultant',
            ],
            [
                'shortname' => 'FMW Administrator',
                'longname' => 'FMW Administrator',
                'seq' => 15,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'fmw-administrator',
            ],
            [
                'shortname' => 'Technical Lead',
                'longname' => 'Technical Lead',
                'seq' => 16,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'technical-lead',
            ],
            [
                'shortname' => 'Sr HR Executive',
                'longname' => 'Sr HR Executive',
                'seq' => 16,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'sr-hr-executive',
            ],
            [
                'shortname' => 'HR Manager',
                'longname' => 'HR Manager',
                'seq' => 17,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hr-manager',
            ],
            [
                'shortname' => 'HR Head',
                'longname' => 'HR Head',
                'seq' => 18,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'hr-head',
            ],
            [
                'shortname' => 'Head Operations',
                'longname' => 'Head Operations',
                'seq' => 19,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'head-operation',
            ],
            [
                'shortname' => 'Admin Executive',
                'longname' => 'Admin Executive',
                'seq' => 20,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'admin-executive',
            ],
            [
                'shortname' => 'Admin Manager',
                'longname' => 'Admin Manager',
                'seq' => 21,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'admin-manager',
            ],
            [
                'shortname' => 'Front Office Executive',
                'longname' => 'Front Office Executive',
                'seq' => 21,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'front-office-executive',
            ],
            [
                'shortname' => 'Managing Director',
                'longname' => 'Managing Director',
                'seq' => 22,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'manging-director',
            ],
            [
                'shortname' => 'IT Manager',
                'longname' => 'IT Manager',
                'seq' => 23,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'it-manager',
            ],
            [
                'shortname' => 'System Admin',
                'longname' => 'System Admin',
                'seq' => 24,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'system-admin',
            ],
        ]);
    }

}
