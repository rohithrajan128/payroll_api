<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class add_superuser_seeder extends Seeder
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
        $parentid = str_replace($quotes, '', $locale);

        $password = 'test1234';
        $password = Hash::make($password);
        DB::table('users')->insert([
            [
                'salutation' => 'Mr',
                'firstname' => 'Super',
                'lastname' => 'User',
                'gender' => 'Male',
                'dob' => '2000-06-07',
                // 'email' => 'superuser@agiles.com.au',
                // 'password' => $password,
                // 'mobile' => '99999999999',
                // 'phone' => '99999999999',
                // 'address' => 'superuser@agiles.com.au',
                'role_id' => 1,
                'slug' => 'Super-User-1',
            ],

        ]);
    }
}
