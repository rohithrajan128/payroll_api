<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_employee_questions_for_exit_interview extends Seeder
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
        ->value('id');

        $exitInterviewLokkupID =  DB::table('lookups')
        ->where('slug', '=', 'exit_interview_process')
        ->where('longname', '=', 'Exit Interview Process')
        ->where('parent_id', '!=', 0)
        ->value('id');

        $Reason_for_leaving =  DB::table('question_sections')
        ->where('parent_menu', '=',  $exitInterviewLokkupID)
        ->where('section_name', '=', 'Reason for Leaving')
        ->where('status', '=', 1)
        ->value('id');
        $working_condition =  DB::table('question_sections')
        ->where('parent_menu', '=',  $exitInterviewLokkupID)
        ->where('section_name', '=', 'Working Conditions')
        ->where('status', '=', 1)
        ->value('id');
        $your_opinion_about_agileidc =  DB::table('question_sections')
        ->where('parent_menu', '=',  $exitInterviewLokkupID)
        ->where('section_name', '=', 'Your Opinion about AgileIDC')
        ->where('status', '=', 1)
        ->value('id');
        $communication_in_agileidc =  DB::table('question_sections')
        ->where('parent_menu', '=',  $exitInterviewLokkupID)
        ->where('section_name', '=', 'Communication in AgileIDC')
        ->where('status', '=', 1)
        ->value('id');
        $about_organisation =  DB::table('question_sections')
        ->where('parent_menu', '=',  $exitInterviewLokkupID)
        ->where('section_name', '=', 'About Organisation')
        ->where('status', '=', 1)
        ->value('id');


    DB::table('questions')->insert([
        [
            'section_id' => $Reason_for_leaving,
            'questions' => 'What are your primary reasons for leaving AgileTS?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'REASON_FOR_LEAVING_COMPANY',
            'field_type' => 'AUTOCOMPLETE',
            'sequence' => 1,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $Reason_for_leaving,
            'questions' => 'What did you like best about your job?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 2,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $Reason_for_leaving,
            'questions' => 'What did you like least about your job?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 3,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $Reason_for_leaving,
            'questions' => 'Did you find your job challenging enough?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 4,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $Reason_for_leaving,
            'questions' => 'How was your workload?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'WORKLOAD_STATUS',
            'field_type' => 'LOV',
            'sequence' => 5,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $Reason_for_leaving,
            'questions' => 'What are the changes in present working conditions that could have made you stay back?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'NEEDS_OF_PRESENT_WORKING_CONDITION',
            'field_type' => 'AUTOCOMPLETE',
            'sequence' => 6,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],




        [
            'section_id' => $working_condition,
            'questions' => 'Was your salary competitive?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 1,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Were your work hours reasonable?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 2,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Were you provided sufficient resources to perform your job?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 3,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Did you enjoy your work?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 4,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Did you enjoy your work?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 5,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Did this position meet your initial expectation of the job?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 6,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Were you satisfied with your performance mangement process?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 7,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Were your work conditions satisfactory?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 8,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $working_condition,
            'questions' => 'Was your workload reasonable',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'YESORNO',
            'field_type' => 'LOV',
            'sequence' => 9,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],



        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Overall Rating',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 1,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Company Benefits',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 2,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Company policies and practices',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 3,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Salary',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 4,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Others',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 5,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Support you received from management & superiors',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 6,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Working Conditions/Environment',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 7,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $your_opinion_about_agileidc,
            'questions' => 'Working Conditions/Environment',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 8,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],


        [
            'section_id' => $communication_in_agileidc,
            'questions' => 'Within your Team',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 1,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $communication_in_agileidc,
            'questions' => 'Throughout the company',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 2,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $communication_in_agileidc,
            'questions' => 'Between your Team Lead and you',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 3,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $communication_in_agileidc,
            'questions' => 'Between Managers and staff',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => 'RATING_LOV',
            'field_type' => 'LOV',
            'sequence' => 4,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],


        [
            'section_id' => $about_organisation,
            'questions' => 'Strengths',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 1,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $about_organisation,
            'questions' => 'Would you recommend AgileTS to a friend as a good place to work?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 2,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $about_organisation,
            'questions' => 'Would you re-consider employment with this company?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 3,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $about_organisation,
            'questions' => 'Weaknesses',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 4,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $about_organisation,
            'questions' => 'Do you have any suggestions for betterment of AgileTS?',
            'role_type_id' => $Employee_role_id,
            'lookup_parent_name' => '',
            'field_type' => 'TEXTFIELD',
            'sequence' => 5,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],

    ]);
    }
}
