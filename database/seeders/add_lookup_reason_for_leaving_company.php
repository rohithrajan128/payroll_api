<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_reason_for_leaving_company extends Seeder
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
                'shortname' => 'REASON_FOR_LEAVING_COMPANY',
                'longname' => 'REASON_FOR_LEAVING_COMPANY',
                'seq' => 31,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'reason_for_leaving_company'
            ],]);

        DB::table('lookups')->insert([
            [              
                'shortname' => 'WORKLOAD_STATUS',
                'longname' => 'WORKLOAD_STATUS',
                'seq' => 32,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'workload_status'
            ],]);

        DB::table('lookups')->insert([
            [              
                'shortname' => 'NEEDS_OF_PRESENT_WORKING_CONDITION',
                'longname' => 'NEEDS_OF_PRESENT_WORKING_CONDITION',
                'seq' => 33,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'needs_of_present_working_conditions'
            ],]);

        $parent_reason_for_leaving_company = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'REASON_FOR_LEAVING_COMPANY')
        ->value('id');
        $parent_workload_status = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'WORKLOAD_STATUS')
        ->value('id');
        $parent_needs_of_present_working_conditions = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'NEEDS_OF_PRESENT_WORKING_CONDITION')
        ->value('id');
 

    DB::table('lookups')->insert([
        [
            'shortname' => 'Better opportunity else where',
            'longname' => 'Better Opportunity else where',
            'seq' => 1,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'better_opportunity_else_where',
        ],
        [
            'shortname' => 'Lack of recognition of work',
            'longname' => 'Lack of recognition of work',
            'seq' => 2,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'lack_of_recognition_of_work',
        ],
        [
            'shortname' => 'Community distance',
            'longname' => 'Community distance',
            'seq' => 3,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'community_distance',
        ],
        [
            'shortname' => 'Difficult with supervisor',
            'longname' => 'Difficult with supervisor',
            'seq' => 4,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'difficult_with_supervisor',
        ],
        [
            'shortname' => 'No advancement in profile',
            'longname' => 'No advancement in profile',
            'seq' => 5,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'no_advancement_in_profile',
        ],
        [
            'shortname' => 'Family circumstances',
            'longname' => 'Family circumstances',
            'seq' => 6,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'family_circumstances',
        ],
        [
            'shortname' => 'Moving out of town',
            'longname' => 'Moving out of town',
            'seq' => 7,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'moving_out_of_town',
        ],
        [
            'shortname' => 'Illness',
            'longname' => 'Illness',
            'seq' => 8,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'illness',
        ],
        [
            'shortname' => 'Retirement',
            'longname' => 'Retirement',
            'seq' => 9,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'retirement',
        ],
        [
            'shortname' => 'Self employment',
            'longname' => 'Self employment',
            'seq' => 10,
            'parent_id' => $parent_reason_for_leaving_company,
            'icon' => '',
            'slug' => 'self_employment',
        ],

    ]);


    DB::table('lookups')->insert([
        [
            'shortname' => 'Too Heavy',
            'longname' => 'Too Heavy',
            'seq' => 1,
            'parent_id' => $parent_workload_status,
            'icon' => '',
            'slug' => 'too_heavy',
        ],
        [
            'shortname' => 'Acceptable',
            'longname' => 'Acceptable',
            'seq' => 2,
            'parent_id' => $parent_workload_status,
            'icon' => '',
            'slug' => 'acceptable',
        ],
        [
            'shortname' => 'Too Light',
            'longname' => 'Too Light',
            'seq' => 3,
            'parent_id' => $parent_workload_status,
            'icon' => '',
            'slug' => 'too_light',
        ],
     
    ]);


    DB::table('lookups')->insert([
        [
            'shortname' => 'Higher Salary',
            'longname' => 'Higher Salary',
            'seq' => 1,
            'parent_id' => $parent_needs_of_present_working_conditions,
            'icon' => '',
            'slug' => 'higher_salary',
        ],
        [
            'shortname' => 'Better job content',
            'longname' => 'Better job content',
            'seq' => 2,
            'parent_id' => $parent_needs_of_present_working_conditions,
            'icon' => '',
            'slug' => 'better_job_content',
        ],
        [
            'shortname' => 'Clearly defined job expectation',
            'longname' => 'Clearly defined job expectation',
            'seq' => 3,
            'parent_id' => $parent_needs_of_present_working_conditions,
            'icon' => '',
            'slug' => 'clearly_defined_job_expectation',
        ],
        [
            'shortname' => 'Better development opportunities',
            'longname' => 'Better development opportunities',
            'seq' => 4,
            'parent_id' => $parent_needs_of_present_working_conditions,
            'icon' => '',
            'slug' => 'better_development_opportunities',
        ],
        [
            'shortname' => 'None of the above',
            'longname' => 'None of the above',
            'seq' => 5,
            'parent_id' => $parent_needs_of_present_working_conditions,
            'icon' => '',
            'slug' => 'none_of_the_above',
        ],
     
    ]);
    }
}
