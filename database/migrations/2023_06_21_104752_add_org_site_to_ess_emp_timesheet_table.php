<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrgSiteToEssEmpTimesheetTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            $table->bigInteger('site_id')->after('org_id')->unsigned()->comment('Site Id')->nullable();
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            //
        });
    }
}
