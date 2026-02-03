<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameColFinancialYearToEssLeaveTransaction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_leave_transaction', function (Blueprint $table) {
            $table->renameColumn('financial_year', 'org_workig_years');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ess_leave_transaction', function (Blueprint $table) {
            //
        });
    }
}
