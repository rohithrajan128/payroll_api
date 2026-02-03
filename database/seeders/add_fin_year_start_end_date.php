<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_fin_year_start_end_date extends Seeder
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
                'parameter_name' => 'FIN_END_DAY_MONTH',
                'parameter_value' => '31-MAR',
                'description' => 'Financial year Start Day of the Month',
                'slug' => 'fin-end-day-month',
            ],
            [
                'parameter_name' => 'FIN_START_DAY_MONTH',
                'parameter_value' => '01-APR',
                'description' => 'Financial year Start Day of the Month',
                'slug' => 'fin-start-day-month',
            ],
        ]);
    }
}
