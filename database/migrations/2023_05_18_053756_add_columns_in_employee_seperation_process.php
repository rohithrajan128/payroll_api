<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsInEmployeeSeperationProcess extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            $table->string('enable_noc_by_manager')->comment('Enable NOC by manager')->nullable()->after('upload_resignation_letter'); 
            $table->string('noc_comments' ,500)->comment('NOC comments')->nullable()->after('enable_noc_by_manager'); 
            $table->string('exit_interview_for_emp_enable')->comment('Exit interview for employee enable')->nullable()->after('noc_comments'); 
            $table->bigInteger('primary_manager_id')->comment('Primary manager ID')->nullable()->after('exit_interview_for_emp_enable'); 
            $table->bigInteger('approved_behalf_id')->comment('Approved Behalf ID')->nullable()->after('primary_manager_id'); 
            $table->bigInteger('approver_id')->comment('Approver ID')->nullable()->after('approved_behalf_id'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            //
        });
    }
}
