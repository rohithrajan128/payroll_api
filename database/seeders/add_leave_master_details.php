<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class add_leave_master_details extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        DB::table('hr_leave_master')->insert([
            [
                'leave_name' => 'Maternity Leave',
                'shortname' => 'ML',
                'leave_description' => 'Maternity Leave',
                'slug' => 'maternity-leave',
            ],
            [
                'leave_name' => 'Paternity Leave',
                'shortname' => 'PL',
                'leave_description' => 'Paternity Leave',
                'slug' => 'paternity-leave',
            ],
            [
                'leave_name' => 'Comp Off',
                'shortname' => 'CO',
                'leave_description' => 'Comp Off',
                'slug' => 'comp-off',
            ],
            [
                'leave_name' => 'Loss of Pay',
                'shortname' => 'LOP',
                'leave_description' => 'Loss of Pay',
                'slug' => 'loss-of-pay',
            ],
            [
                'leave_name' => 'Bereavement Leave',
                'shortname' => 'BL',
                'leave_description' => 'Bereavement Leave',
                'slug' => 'berevement-leave',
            ],
            [
                'leave_name' => 'Earned Leave',
                'shortname' => 'EL',
                'leave_description' => 'Earned Leave',
                'slug' => 'earned_leave',
            ],
            [
                'leave_name' => 'Casual Leave',
                'shortname' => 'CL',
                'leave_description' => 'Casual Leave',
                'slug' => 'casual-leave',
            ],
            [
                'leave_name' => 'Sick Leave',
                'shortname' => 'SL',
                'leave_description' => 'Sick Leave',
                'slug' => 'sick-leave',
            ],
          
          
          
         
          
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
