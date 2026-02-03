<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class add_manager_role_seeder extends Seeder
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
                'rolename' => 'Manager',
                'role_display_name' => 'Manager',
                'roledescription' => 'Manager',
                'slug' => 'manager',
            ],
        ]);
    }
}
