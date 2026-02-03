<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColomnNotEnableEmpReasonInEmployeeSeperationProcess extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            $table->string('not_enable_emp_reason',2000)->after('noc_comments')->comment('Reason for not enable employee exit interview')->nullable();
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
