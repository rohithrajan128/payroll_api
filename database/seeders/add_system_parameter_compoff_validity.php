<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_system_parameter_compoff_validity extends Seeder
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
                'parameter_name' => 'COMPOFF_VALIDITY',
                'parameter_value' => '30',
                'description' => 'validity to avail compoff leave',
                'slug' => 'compoff_validity',
            ],
        ]);
    }
}
