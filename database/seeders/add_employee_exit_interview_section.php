<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_employee_exit_interview_section extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $Employee_role_id = DB::table('roles')
        ->where('rolename', '=', 'Employee')
        ->pluck('id');
        
        $exitInterviewLokkupID =  DB::table('lookups')
        ->where('slug', '=', 'exit_interview_process')
        ->where('longname', '=', 'Exit Interview Process')
        ->where('parent_id', '!=', 0)
        ->value('id');

    DB::table('question_sections')->insert([
        [
            'parent_menu' => $exitInterviewLokkupID,
            'description' => 'Exit Interview Sections of Employees',
            'section' => 'Section 1',
            'section_name' => 'Reason for Leaving',
            'visible_to' => $Employee_role_id,
        ],
        [
            'parent_menu' => $exitInterviewLokkupID,
            'description' => 'Exit Interview Sections of Employees',
            'section' => 'Section 2',
            'section_name' => 'Working Conditions',
            'visible_to' => $Employee_role_id,
        ],
        [
            'parent_menu' => $exitInterviewLokkupID,
            'description' => 'Exit Interview Sections of Employees',
            'section' => 'Section 3',
            'section_name' => 'Your Opinion about AgileIDC',
            'visible_to' => $Employee_role_id,
        ],
        [
            'parent_menu' => $exitInterviewLokkupID,
            'description' => 'Exit Interview Sections of Employees',
            'section' => 'Section 4',
            'section_name' => 'Communication in AgileIDC',
            'visible_to' => $Employee_role_id,
        ],
        [
            'parent_menu' => $exitInterviewLokkupID,
            'description' => 'Exit Interview Sections of Employees',
            'section' => 'Section 5',
            'section_name' => 'About Organisation',
            'visible_to' => $Employee_role_id,
        ],
    ]);
    }
}
