<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class update_superuser_password extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $newpassword = '123456';
        $newpassword = Hash::make($newpassword);

        $superuser_id_user = DB::table('users')
            ->where('email', '=', 'superuser@agileidc.com')
            ->pluck('id');
        $quotes = ['[', ']'];
        $super_user_id = str_replace($quotes, '', $superuser_id_user);

        $UpdatePassword = User::find($super_user_id);
        $UpdatePassword->password = $newpassword;
        $UpdatePassword->save();
    }
}
