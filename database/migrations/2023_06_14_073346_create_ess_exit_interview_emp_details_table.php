<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEssExitInterviewEmpDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ess_exit_interview_emp_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->string('empno', 100)->comment('Employee Number')->nullable();
            $table->date('date_of_exit_interview')->comment('date of exit inteview')->nullable(); 
            $table->integer('edit_flag')->default(0)->comment('Edit flag')->nullable();
            $table->integer('edit_status')->default(0)->comment('Edit status')->nullable();
            $table->string('new_join_org_name', 255)->comment('New Joining organisation name')->nullable();
            $table->string('new_join_org_position', 255)->comment('Position in New joining Organisation')->nullable();
            $table->date('new_org_join_date')->comment('date of joining new organisation')->nullable();
            $table->string('slug', 1000)->comment('Uniquely generated slug for exit employee emp details');
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ess_exit_interview_emp_details');
    }
}
