<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableEssEmpTimesheetAddActivityName extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            $table->string('activity_name')->comment('Activity name')->after('task_name')->nullable();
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
