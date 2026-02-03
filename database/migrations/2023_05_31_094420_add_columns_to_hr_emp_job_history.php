<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToHrEmpJobHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_job_history', function (Blueprint $table) {
            $table->string('previous_emp_id')->comment('Previous employee id')->nullable()->after('last_reporting_manager'); 
            $table->string('job_location')->comment('Job location')->nullable()->after('previous_emp_id'); 
            $table->string('reporting_manager_designation')->comment('Reporting manager designation')->nullable()->after('job_location'); 
            $table->string('exit_formality_status')->comment('Exit formality status')->nullable()->after('reporting_manager_designation'); 
            $table->string('reason_exit_pending')->comment('Reason for pending status for exit foemality')->nullable()->after('exit_formality_status'); 
            $table->string('notice_period_status')->comment('Notice period status')->nullable()->after('reason_exit_pending'); 
            $table->string('reason_for_pending_notice')->comment('Reason for not serving notice period')->nullable()->after('notice_period_status'); 
            $table->string('hr_name')->comment('name of the HR')->nullable()->after('reason_for_pending_notice'); 
            $table->string('hr_email')->comment('Email ID of the HR')->nullable()->after('hr_name'); 
            $table->string('hr_contact')->comment('Contact number of the HR')->nullable()->after('hr_email'); 
            $table->string('last_manager_email')->comment('Email ID of last reporting manager')->nullable()->after('last_reporting_manager'); 
            
        });
    }













    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_emp_job_history', function (Blueprint $table) {
            //
        });
    }
}
