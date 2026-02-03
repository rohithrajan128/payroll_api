<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColomnOrgIdInEssEmpTimesheet extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            $table->integer('org_id')->comment('Organisation Id')->after('emp_id')->nullable();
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
