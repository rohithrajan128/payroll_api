<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropExceptionColumnsFromHrLeaveMaster extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_leave_master', function (Blueprint $table) {
            $table->dropColumn('exception_department');
            $table->dropColumn('exception_role');
            $table->dropColumn('exception_designation');
            $table->dropColumn('exception_emp_type');
            $table->dropColumn('exception_site_id');
        });         
            
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_leave_master', function (Blueprint $table) {
            //
        });
    }
}
