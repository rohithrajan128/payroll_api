<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Seeder;

class add_manager_noc_questions_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {






    //     $parent = DB::table('lookups')
    //     ->select('id')
    //     ->where('shortname', '=', 'FACILITIES_NEAR_BY')
    //     ->pluck('id');
    // $quotes = ['[',']'];
    // $parentid = str_replace($quotes, '', $parent);


        $parent_menu = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'Exit Interview Process')
        ->pluck('id');
    $quotes = ['[',']'];
    $parent_menu = str_replace($quotes, '', $parent_menu);


        $roles = DB::table('roles')
        ->select('id')
        ->where('role_display_name', '=', 'Manager')
        ->pluck('id');
    $quotes = ['[',']'];
    $role_id = str_replace($quotes, '', $roles);


    DB::table('question_sections')->insert([

        [
            'parent_menu' => $parent_menu,
            'description' => 'Manager NOC',
            'section' => 'Section 1',
            'section_name' => 'Manager NOC Section',
            'visible_to' => $roles,
            'status' => 1,
        ],

    ]);

    $section_id = DB::table('question_sections')
    ->select('id')
    ->where('section_name', '=', 'Manager NOC Section')
    ->pluck('id');
$quotes = ['[',']'];
$section_id = str_replace($quotes, '', $section_id);


    DB::table('questions')->insert([

        [
            'section_id' => $section_id,
            'questions' => 'Timesheet submited till date?',
            'role_type_id' => $role_id,
            'lookup_parent_name' => null,
            'field_type' => 'RADIO BUTTON',
            'sequence' => 1,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],

        [
            'section_id' => $section_id,
            'questions' => 'Knowledge transfer completed?',
            'role_type_id' => $role_id,
            'lookup_parent_name' => null,
            'field_type' => 'RADIO BUTTON',
            'sequence' => 2,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $section_id,
            'questions' => 'Knowledge transfer done to?',
            'role_type_id' => $role_id,
            'lookup_parent_name' => 'Employee',
            'field_type' => 'LOV',
            'sequence' => 3,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $section_id,
            'questions' => 'FTP Backup of all code verified?',
            'role_type_id' => $role_id,
            'lookup_parent_name' => null,
            'field_type' => 'RADIO BUTTON',
            'sequence' => 4,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],
        [
            'section_id' => $section_id,
            'questions' => 'Remarks',
            'role_type_id' => $role_id,
            'lookup_parent_name' => null,
            'field_type' => 'TEXTAREA',
            'sequence' => 5,
            'is_field_required' => 'Yes',
            'status' => 1,
        ],

    ]);




}
    }

