<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableHrEmployeeEduDetailsChangeYear extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_employee_edu_details', function (Blueprint $table) {
            $table->string('year_of_passing' , 10)->comment('Year of passing for emp education')->nullable()->change();
            $table->string('year_of_enrolment' , 10)->comment('Year of enrolment for emp education')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_employee_edu_details', function (Blueprint $table) {
            //
        });
    }
}
