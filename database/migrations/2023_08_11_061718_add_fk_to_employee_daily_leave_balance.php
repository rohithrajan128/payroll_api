<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkToEmployeeDailyLeaveBalance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_daily_leave_balance', function (Blueprint $table) {
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->foreign('leave_type_id')->references('id')->on('hr_leave_master')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_daily_leave_balance', function (Blueprint $table) {
            //
        });
    }
}
