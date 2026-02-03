<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkHrLeaveCalcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_leave_calc_setup', function (Blueprint $table) {
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
            $table->foreign('leave_id')->references('id')->on('hr_leave_master')->onDelete('CASCADE');
            $table->foreign('current_calculation_type_id')->references('id')->on('lookups')->onDelete('CASCADE');
            $table->foreign('next_calculation_type_id')->references('id')->on('lookups')->onDelete('CASCADE');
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
