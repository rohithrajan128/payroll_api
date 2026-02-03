<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_system_parameter_app_logo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('system_parameter')->insert([
            [
                'parameter_name' => 'APP_LOGO',
                'parameter_value' => '',
                'description' => 'Default Image for the App',
                'is_file_upload' => 1,
                'slug' => 'app_logo',
            ],
        ]);
    }
}
