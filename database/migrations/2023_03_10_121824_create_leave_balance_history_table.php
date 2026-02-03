<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveBalanceHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_balance_history', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Leave Balance History');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the Employee')->nullable();
            $table->bigInteger('leave_type_id')->unsigned()->comment('Fk for the Leave Master')->nullable();
            $table->string('financial_year')->comment('Financial year')->nullable();
            $table->decimal('leave_credit',18,15)->comment('Leaves credited each month')->nullable();
            $table->decimal('leave_taken',18,15)->comment('how many leaves employee has taken')->nullable();
            $table->decimal('leave_total',18,15)->comment('Total number of leaves of an employee ')->nullable();
            $table->string('months')->comment('From which month leave is calculated')->nullable();
            $table->string('years')->comment('Number of years')->nullable();
            $table->string('slug',1000)->comment('uniquely generated slug')->nullable();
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
        Schema::dropIfExists('leave_balance_history');
    }
}
