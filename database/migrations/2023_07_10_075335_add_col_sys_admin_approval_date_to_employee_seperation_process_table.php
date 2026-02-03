<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColSysAdminApprovalDateToEmployeeSeperationProcessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            $table->date('system_admin_approval_date')->comment('Date of system admin approval')->after('submit_system_admin_questions')->nullable(); 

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
