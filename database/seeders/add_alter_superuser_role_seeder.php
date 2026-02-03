<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_alter_superuser_role_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user_id = DB::table('hr_employee')
            ->select('id')
            ->where('slug', '=', 'Super-User-1')
            ->pluck('id');

        $braces = ['[', ']'];
        $super_user_id = str_replace($braces, '', $user_id);

        $rolename = DB::table('roles')
            ->select('id')
            ->where('rolename', '=', 'SuperUser')
            ->pluck('id');

        $quotes = ['[', ']'];
        $role_id = str_replace($quotes, '', $rolename);

        DB::table('fnd_user_role')->insert([
            [
                'user_id' => $super_user_id,
                'role_id' => $role_id,

            ],

        ]);

    }
}
