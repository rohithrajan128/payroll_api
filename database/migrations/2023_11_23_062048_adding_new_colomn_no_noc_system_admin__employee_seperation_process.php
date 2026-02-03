<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColomnNoNocSystemAdminEmployeeSeperationProcess extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            $table->string('system_admin_no_noc_comment',2000)->after('not_enable_emp_reason')->comment('Reason for not enable NOC for system admin')->nullable();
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
