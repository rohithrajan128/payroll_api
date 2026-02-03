<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableHrEmployeeEduDetailsClassObtained extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_employee_edu_details', function (Blueprint $table) {
            $table->bigInteger('class_obtained')->comment('Class obtaind for emp education')->nullable()->change();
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
