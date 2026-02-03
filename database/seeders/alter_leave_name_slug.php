<?php

namespace Database\Seeders;
use Log;
use App\Models\LookUp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class alter_leave_name_slug extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       
        $leave_name_id = LookUp::where('shortname', 'LEAVE_NAME')->where('slug', 'nationality')->where('parent_id',0)->value('id');
        LookUp::where('id', $leave_name_id)->update([
            'slug' => 'leave_name',
        ]);
    }
}
