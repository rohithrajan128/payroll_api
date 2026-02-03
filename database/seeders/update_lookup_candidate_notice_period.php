<?php

namespace Database\Seeders;

use App\Models\LookUp;
use DB;
use Illuminate\Database\Seeder;

class update_lookup_candidate_notice_period extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $notice_period_id = LookUp::where('shortname', 'NOTICE PERIOD')->where('slug', 'notice_period')->value('id');
        $passport_expiry_id = LookUp::where('shortname', 'PASSPORT EXPIRY')->where('slug', 'passport_expiry')->value('id');
        $child_notice_period_delete = LookUp::where('parent_id', $notice_period_id)->delete();
        $child_passport_expiry = LookUp::where('parent_id', $passport_expiry_id)->delete();
        DB::table('lookups')->insert([
            [
                'shortname' => '15 Days or Less',
                'longname' => '15 Days or Less',
                'seq' => 1,
                'parent_id' => $notice_period_id,
                'icon' => '',
                'slug' => '15_days_less',
            ],
            [
                'shortname' => '1 Month',
                'longname' => '1 Month',
                'seq' => 2,
                'parent_id' => $notice_period_id,
                'icon' => '',
                'slug' => '1_month',
            ],
            [
                'shortname' => '2 Months',
                'longname' => '2 Months',
                'seq' => 3,
                'parent_id' => $notice_period_id,
                'icon' => '',
                'slug' => '2_month',
            ],
            [
                'shortname' => '3 Months',
                'longname' => '3 Months',
                'seq' => 4,
                'parent_id' => $notice_period_id,
                'icon' => '',
                'slug' => '3_month',
            ],

            [
                'shortname' => 'More than 3 Months',
                'longname' => 'More than 3 Months',
                'seq' => 5,
                'parent_id' => $notice_period_id,
                'icon' => '',
                'slug' => 'more_than_3_month',
            ],
            [
                'shortname' => 'Serving Notice Period',
                'longname' => 'Serving Notice Period',
                'seq' => 6,
                'parent_id' => $notice_period_id,
                'icon' => '',
                'slug' => 'serving_notice_period',
            ],

            [
                'shortname' => 'No Passport',
                'longname' => 'No Passport',
                'seq' => 1,
                'parent_id' => $passport_expiry_id,
                'icon' => '',
                'slug' => 'No_Passport',
            ],
            [
                'shortname' => 'Less than 6 Months',
                'longname' => 'Less than 6 Months',
                'seq' => 2,
                'parent_id' => $passport_expiry_id,
                'icon' => '',
                'slug' => 'Less_than_6_Months',
            ],
            [
                'shortname' => '6 to 12 months',
                'longname' => '6 to 12 months',
                'seq' => 3,
                'parent_id' => $passport_expiry_id,
                'icon' => '',
                'slug' => '6_to_12_months',
            ],
            [
                'shortname' => 'More than 1 Year',
                'longname' => 'More than 1 Year',
                'seq' => 4,
                'parent_id' => $passport_expiry_id,
                'icon' => '',
                'slug' => '1 Year',
            ],
            [
                'shortname' => 'More than 2 years',
                'longname' => 'More than 2 years',
                'seq' => 5,
                'parent_id' => $passport_expiry_id,
                'icon' => '',
                'slug' => '2 years',
            ],
            [
                'shortname' => 'HIGHEST QUALIFICATION',
                'longname' => 'HIGHEST QUALIFICATION',
                'seq' => 22,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'highest_qualification',
            ],
        ]);

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'HIGHEST QUALIFICATION')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'Doctarate/PhD',
                'longname' => 'Doctarate/PhD',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'doctarate_php',
            ],
            [
                'shortname' => 'Master/Post Graduation',
                'longname' => 'Master/Post Graduation',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'Master/Post_Graduation',
            ],
            [
                'shortname' => 'Graduation/Diploma',
                'longname' => 'Graduation/Diploma',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'Graduation/Diploma',
            ],

            [
                'shortname' => '12th',
                'longname' => '12th',
                'seq' => 4,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => '12th',
            ],
            [
                'shortname' => '10th',
                'longname' => '10th',
                'seq' => 5,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => '10th',
            ],
            [
                'shortname' => 'Below 10th',
                'longname' => 'Below 10th',
                'seq' => 6,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'Below_10th',
            ],

        ]);

    }
}
