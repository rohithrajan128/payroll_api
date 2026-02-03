<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColOrWorkingYearsToLeaveBalanceHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leave_balance_history', function (Blueprint $table) {
            $table->string('org_working_years')->comment('Financial year or Canlender Year')->after('leave_type_id')->nullable();
            // $table->dropForeign('leave_balance_history_financial_year_foreign');
            // $table->dropColumn('financial_year');
            // $table->dropColumn('calender_year');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leave_balance_history', function (Blueprint $table) {
            //
        });
    }
}
