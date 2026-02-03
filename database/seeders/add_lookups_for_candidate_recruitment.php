<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookups_for_candidate_recruitment extends Seeder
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
                'shortname' => 'POSITION APPLIED FOR',
                'longname' => 'POSITION APPLIED FOR',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'position_applied_for',
            ],
            [
                'shortname' => 'NOTICE PERIOD',
                'longname' => 'NOTICE PERIOD',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'notice_period',
            ],
            [
                'shortname' => 'WILLINGNESS TO TRAVEL',
                'longname' => 'WILLINGNESS TO TRAVEL',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'willingness_to_travel',
            ],
            [
                'shortname' => 'PASSPORT EXPIRY',
                'longname' => 'PASSPORT EXPIRY',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'passport_expiry',
            ]
        ]); 

        $parent_id_position_applied_for = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'POSITION APPLIED FOR')
            ->value('id');

        $parent_id_notice_period = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'NOTICE PERIOD')
            ->value('id');

        $parent_id_willingness_to_travel = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'WILLINGNESS TO TRAVEL')
            ->value('id');
        $parent_id_passport_expiry = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'PASSPORT EXPIRY')
            ->value('id');

        DB::table('lookups')->insert([
            [
                'shortname' => 'Oracle Apex Developer',
                'longname' => 'Oracle Apex Developer',
                'seq' => 1,
                'parent_id' => $parent_id_position_applied_for,
                'icon' => '',
                'slug' => 'oracle_apex_developer',
            ],
            [
                'shortname' => 'Oracle EBS Functional',
                'longname' => 'Oracle EBS Functional (Discrete Manufacturing)',
                'seq' => 2,
                'parent_id' => $parent_id_position_applied_for,
                'icon' => '',
                'slug' => 'oracle_ebs_functional',
            ],
            [
                'shortname' => 'Oracle OIC',
                'longname' => 'Oracle OIC',
                'seq' => 3,
                'parent_id' => $parent_id_position_applied_for,
                'icon' => '',
                'slug' => 'oracle_oic',
            ],
            [
                'shortname' => 'Oracle Command Center',
                'longname' => 'Oracle Command Center',
                'seq' => 4,
                'parent_id' => $parent_id_position_applied_for,
                'icon' => '',
                'slug' => 'oracle_command_center',
            ],
            [
                'shortname' => 'Oracle Integration and Lead Developer',
                'longname' => 'Oracle Integration and Lead Developer',
                'seq' => 5,
                'parent_id' => $parent_id_position_applied_for,
                'icon' => '',
                'slug' => 'oracle_integration_and_lead_developer',
            ],
            [
                'shortname' => 'Senior Oracle Developer',
                'longname' => 'Senior Oracle Developer (Technical)',
                'seq' => 6,
                'parent_id' => $parent_id_position_applied_for,
                'icon' => '',
                'slug' => 'senior_oracle_developer',
            ],

            [
                'shortname' => 'Immediate Joiner',
                'longname' => 'Immediate Joiner',
                'seq' => 1,
                'parent_id' => $parent_id_notice_period,
                'icon' => '',
                'slug' => 'immediate_joiner',
            ],
            [
                'shortname' => 'Less than 15 Days',
                'longname' => 'Less than 15 Days',
                'seq' => 2,
                'parent_id' => $parent_id_notice_period,
                'icon' => '',
                'slug' => '<15_days',
            ],
            [
                'shortname' => 'Within 15 to 30 Days',
                'longname' => 'Within 15 to 30 Days',
                'seq' => 3,
                'parent_id' => $parent_id_notice_period,
                'icon' => '',
                'slug' => '15_30_days',
            ],
            [
                'shortname' => '45 Days',
                'longname' => '45 Days',
                'seq' => 4,
                'parent_id' => $parent_id_notice_period,
                'icon' => '',
                'slug' => '45_days',
            ],
            [
                'shortname' => '60 Days',
                'longname' => '60 Days',
                'seq' => 5,
                'parent_id' => $parent_id_notice_period,
                'icon' => '',
                'slug' => '60_days',
            ],
            [
                'shortname' => '90 Days',
                'longname' => '90 Days',
                'seq' => 6,
                'parent_id' => $parent_id_notice_period,
                'icon' => '',
                'slug' => '90_days',
            ],

            [
                'shortname' => 'I can travel immediately',
                'longname' => 'I can travel immediately',
                'seq' => 1,
                'parent_id' => $parent_id_willingness_to_travel,
                'icon' => '',
                'slug' => 'i_can_travel_immediately',
            ],
            [
                'shortname' => 'I can travel when I join',
                'longname' => 'I can travel when I join',
                'seq' => 2,
                'parent_id' => $parent_id_willingness_to_travel,
                'icon' => '',
                'slug' => 'i_can_travel_when_i_join',
            ],
            [
                'shortname' => 'No, I cannot travel abroad',
                'longname' => 'No, I cannot travel abroad',
                'seq' => 3,
                'parent_id' => $parent_id_willingness_to_travel,
                'icon' => '',
                'slug' => 'i_cannot_travel_abroad',
            ],
            [
                'shortname' => 'Within 1 Year',
                'longname' => 'Within 1 Year',
                'seq' => 1,
                'parent_id' => $parent_id_passport_expiry,
                'icon' => '',
                'slug' => 'within_one_year',
            ],
            [
                'shortname' => '1 - 2 Year',
                'longname' => '1 - 2 Year',
                'seq' => 2,
                'parent_id' => $parent_id_passport_expiry,
                'icon' => '',
                'slug' => '1_2_years',
            ],
            [
                'shortname' => 'Above 3 Years',
                'longname' => 'Above 3 Years',
                'seq' => 3,
                'parent_id' => $parent_id_passport_expiry,
                'icon' => '',
                'slug' => 'above_three_years',
            ],
        ]);
    }
}
