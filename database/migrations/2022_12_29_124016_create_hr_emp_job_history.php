<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpJobHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_job_history', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->bigInteger('type_id')->unsigned()->comment('Fk for lookups')->nullable();
            $table->string('employer_name', 100)->comment('Emp name in emp job history')->nullable();
            $table->date('start_date')->comment('Start date for emp job history')->nullable();
            $table->date('end_date')->comment('End date for emp education')->nullable();
            $table->string('designation', 100)->comment('Designation in emp job history')->nullable();
            $table->string('reason_for_leaving', 100)->comment('Reason for change in emp job history')->nullable();
            $table->string('last_reporting_manager', 500)->comment('Last reporting manager in emp job history')->nullable();
            $table->string('employer_contact', 100)->comment('Employee contract type')->nullable();
            $table->string('employer_email', 100)->comment('Email of emp job history')->nullable();
            $table->string('employer_website', 100)->comment('Website of emp job history')->nullable();
            $table->string('employer_phone', 100)->comment('Phone of emp job history')->nullable();
            $table->string('comments', 100)->comment('Comments for emp education')->nullable();
            $table->string('modifiable')->comment('Is this emp job history  modifiable?.')->nullable();
            $table->string('deleted')->comment('Is this emp job history deleted?')->nullable();
            $table->string('source', 100)->comment('Source of the emp job history')->nullable();
            $table->string('attribute1', 500)->comment('Attribute1 for employee education')->nullable();
            $table->string('attribute2', 500)->comment('Attribute2 for employee education')->nullable();
            $table->string('attribute3', 500)->comment('Attribute3 for employee education')->nullable();
            $table->string('attribute4', 500)->comment('Attribute4 for employee education')->nullable();
            $table->string('attribute5', 500)->comment('Attribute5 for employee education')->nullable();
            $table->string('ctc', 500)->comment('Ctc of the emp job history')->nullable();
            $table->string('designation_time_of_join', 100)->comment('Deisgnation time of joining')->nullable();
            $table->string('key_skills', 1000)->comment('Key skills of an employee')->nullable();
            $table->bigInteger('job_status')->unsigned()->comment('Current or Previous')->nullable();
            $table->bigInteger('job_status_id')->unsigned()->comment('Status of job of an employee')->nullable();
            $table->bigInteger('emp_status')->unsigned()->comment('Employee Status such as Trainee etc.')->nullable();
            $table->integer('status')->comment('Status for emp job history')->nullable();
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
        Schema::dropIfExists('hr_emp_job_history');
    }
}
