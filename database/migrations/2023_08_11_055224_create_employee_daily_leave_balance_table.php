<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeDailyLeaveBalanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_daily_leave_balance', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Leave Balance History');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the Employee')->nullable();
            $table->bigInteger('leave_type_id')->unsigned()->comment('Fk for the Leave Master')->nullable();
            $table->string('org_working_years')->comment('Financial year or Canlender Year')->nullable();
            $table->decimal('leave_credit',18,15)->comment('Leaves credited each month')->nullable();
            $table->decimal('leave_taken',18,15)->comment('how many leaves employee has taken')->nullable();
            $table->decimal('leave_total',18,15)->comment('Total number of leaves of an employee ')->nullable();
            $table->decimal('lop_days_count',18,15)->comment('Total number of leaves taken as loss of pay')->nullable();
            $table->string('lop_status',10)->comment('lop debit status')->nullable();
            $table->string('months')->comment('From which month leave is calculated')->nullable();
            $table->string('years')->comment('Number of years')->nullable();
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_daily_leave_balance');
    }
}
