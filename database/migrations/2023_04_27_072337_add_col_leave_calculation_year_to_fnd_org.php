<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColLeaveCalculationYearToFndOrg extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fnd_org', function (Blueprint $table) {
        $table->string('leave_calculation_year')->comment('Leave Calculation Year Finacial year or Calender')->nullable()->after('working_days'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fnd_org', function (Blueprint $table) {
            //
        });
    }
}
