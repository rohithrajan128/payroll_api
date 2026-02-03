<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkEmpTimesheet extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            $table->foreign('project_id')->references('id')->on('pmo_project')->onDelete('CASCADE');   
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');   
            $table->foreign('approver_id')->references('id')->on('hr_employee')->onDelete('CASCADE');   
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
