<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\HrEmployee;
use App\Models\User;
class update_superuser_auto_gen_emp_id extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $superuser_id_user = DB::table('users')
            ->where('email', '=', 'superuser@agileidc.com')
            ->pluck('emp_id');

        $quotes = ['[', ']'];
        $super_user_id = str_replace($quotes, '', $superuser_id_user);
    
        $hr_user_id =  HrEmployee::where('id',$super_user_id)->value('id');
        $updatehrEmptable = HrEmployee::find($hr_user_id);
        $updatehrEmptable->empno = 'SU001';
        $updatehrEmptable->save();

        $user_id =  User::where('emp_id',$super_user_id)->value('id');
        $UpdateuserSuperuser = User::find($user_id);
        $UpdateuserSuperuser->auto_gen_emp_id = 'SU001';
        $UpdateuserSuperuser->save();
    }
}
