<?php

namespace Database\Seeders;

use App\Models\LookUp;
use DB;
use Illuminate\Database\Seeder;

class update_lookup_candidate_notice_period_remove_serving_notice_period extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $notice_period_id = LookUp::where('shortname', 'NOTICE PERIOD')->where('slug', 'notice_period')->value('id');
        $child_serving_notice_period_id = LookUp::where('parent_id', $notice_period_id)->where('shortname','Serving Notice Period')->value('id');
        $delete_child_notice_period = LookUp::where('id', $child_serving_notice_period_id)->delete();
    }
}
