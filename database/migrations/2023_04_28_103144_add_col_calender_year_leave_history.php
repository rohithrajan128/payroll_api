<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColCalenderYearLeaveHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leave_balance_history', function (Blueprint $table) {
         $table->string('calender_year')->after('financial_year')->comment('Calculate leave based on calneder or finacial year')->nullable();
            $table->unsignedBigInteger('financial_year')->comment('Financial year')->nullable()->change();
            $table->foreign('financial_year')->references('id')->on('fnd_financial_year_master')->onDelete('CASCADE');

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
