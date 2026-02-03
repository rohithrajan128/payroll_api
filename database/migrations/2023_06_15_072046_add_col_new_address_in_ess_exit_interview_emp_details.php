<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColNewAddressInEssExitInterviewEmpDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_exit_interview_emp_details', function (Blueprint $table) {
            $table->string('new_address',500)->after('new_contact_no')->comment('new address')->nullable();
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
