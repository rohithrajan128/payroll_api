<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColNewEmailAndNewMobileNoInEssExitInterviewEmpDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_exit_interview_emp_details', function (Blueprint $table) {
            $table->integer('new_contact_no')->after('new_org_join_date')->comment('New Mobile Number')->nullable();
            $table->string('new_email_id')->after('new_contact_no')->comment('New Email Id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ess_exit_interview_emp_details', function (Blueprint $table) {
            //
        });
    }
}
