<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToEssEmpTimesheet extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
        $table->string('adjust_comoff_leave')->comment('Adjust Compoff leave')->nullable()->after('unique_id_compoff'); 
        $table->string('compoff_type')->comment('Compoff type')->nullable()->after('adjust_comoff_leave'); 
        $table->string('day_type')->comment('Day type first/second half or full day')->nullable()->after('compoff_type'); 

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
