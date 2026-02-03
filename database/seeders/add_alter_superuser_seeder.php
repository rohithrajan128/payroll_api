<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class add_alter_superuser_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $locale = DB::table('roles')
            ->select('id')
            ->where('rolename', '=', 'SuperUser')
            ->pluck('id');

        $quotes = ['[', ']'];
        $role_id = str_replace($quotes, '', $locale);

        $password = 'test1234';
        $password = Hash::make($password);
        DB::table('hr_employee')->insert([
            [
                'salutation' => 'Mr',
                'firstname' => 'Super',
                'lastname' => 'User',
                'gender' => 'Male',
                'dob' => '2000-06-07',
                'role_id' => $role_id,
                'slug' => 'Super-User-1',
            ],

        ]);

        $user_id = DB::table('hr_employee')
            ->where('slug', '=', 'Super-User-1')
            ->pluck('id');

        $braces = ['[', ']'];
        $super_user_id = str_replace($braces, '', $user_id);
        DB::table('users')->insert([
            [
                'email' => 'superuser@agileidc.com',
                'password' => $password,
                'emp_id' => $super_user_id,
            ],
        ]);

    }
}
