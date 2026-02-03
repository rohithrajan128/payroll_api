<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeSeperationProcess extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_seperation_process', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for employee seperation table');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the hr employee')->nullable();
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE'); 
            $table->bigInteger('org_id')->comment('organisation id')->nullable();
            $table->bigInteger('site_id')->comment('site id')->nullable();
            $table->string('reason_for_relieving')->comment('Reason for releiving')->nullable();
            $table->string('remark')->comment('Remark')->nullable();
            $table->date('relieving_date')->comment('Relieving date')->nullable();
            $table->date('tentative_last_working_day')->comment('Tentative last working date')->nullable();
            $table->date('resignation_submitted_on')->comment('Resignation subimteed on')->nullable();
            $table->string('upload_resignation_letter' , 500)->comment('File name of resignation letter')->nullable();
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
        Schema::dropIfExists('employee_seperation_process');
    }
}
