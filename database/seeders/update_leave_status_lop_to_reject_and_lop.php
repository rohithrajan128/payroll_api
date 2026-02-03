<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\LookUp;
use Log;
class update_leave_status_lop_to_reject_and_lop extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    
    {

        $leavestatusID =  LookUp::where('shortname','LEAVE_STATUS')->where('slug','leave_status')->value('id');
        $lop_status_id = LookUp::where('shortname', 'LOP')->where('parent_id', $leavestatusID)->value('id');
        $updateLopLookup = LookUp::find($lop_status_id);
        $updateLopLookup->longname = 'REJECT & LOP';
        $updateLopLookup->save();

    }
}
