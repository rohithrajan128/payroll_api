<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColSubmitEmpQuestionsInEmployeeSeperationProcess extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            $table->integer('submit_emp_questions')->after('noc_comments')->default(0)->comment('is employee submit questions')->nullable();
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
