<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_role_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('roles')->insert([
            [
                'rolename' => 'SuperUser',
                'role_display_name' => 'SuperUser',
                'roledescription' => 'SuperUser',
                'slug' => 'superuser',
            ],
            [
                'rolename' => 'Admin',
                'role_display_name' => 'Admin',
                'roledescription' => 'Admin',
                'slug' => 'admin',
            ],
            [
                'rolename' => 'HR',
                'role_display_name' => 'HR',
                'roledescription' => 'HR',
                'slug' => 'hr',
            ],
            [
                'rolename' => 'Employee',
                'role_display_name' => 'Employee',
                'roledescription' => 'Employee',
                'slug' => 'emp',
            ],
        ]);
    }
}
