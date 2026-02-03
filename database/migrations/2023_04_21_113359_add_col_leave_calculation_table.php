<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColLeaveCalculationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_leave_calc_setup', function (Blueprint $table) {
            $table->string('effective_year')->comment('Effective year of the leave ')->nullable()->after('next_calculation_type_id'); 
            $table->date('effective_end_date')->comment('End Date of the leave ')->nullable()->after('effective_date'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
