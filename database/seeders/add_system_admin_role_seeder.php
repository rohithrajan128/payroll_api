<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_system_admin_role_seeder extends Seeder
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
                'rolename' => 'System Admin',
                'role_display_name' => 'System Admin',
                'roledescription' => 'System Admin',
                'slug' => 'system_admin',
            ],
        ]);
    }
}
