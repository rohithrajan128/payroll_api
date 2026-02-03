<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmployeeEduDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_employee_edu_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->bigInteger('type_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->string('institute_name', 100)->comment('Institute name for emp education')->nullable();
            $table->string('university_name', 100)->comment('This is the university name of the employee.')->nullable();
            $table->bigInteger('program')->unsigned()->comment('Program for the emp education details')->nullable();
            $table->string('subject_major', 100)->comment('This is the specilisation subject of the employee.')->nullable();
            $table->string('enrolment_no', 1000)->comment('This is the unique roll number of the employee.')->nullable();
            $table->date('start_date')->comment('Start date for emp education')->nullable();
            $table->date('end_date')->comment('End date for emp education')->nullable();
            $table->date('year_of_passing')->comment('Year of passing for emp education')->nullable();
            $table->string('class_obtained', 100)->comment('Class obtaind for emp education')->nullable();
            $table->string('grade', 100)->comment('Grade for emp education')->nullable();
            $table->string('comments', 100)->comment('Comments for emp education')->nullable();
            $table->string('modifiable')->comment('Is this  employee education  modifiable?.')->nullable();
            $table->string('deleted')->comment('Is this for employee deleted?.')->nullable();
            $table->string('source', 100)->comment('Source for employee')->nullable();
            $table->string('attribute1', 500)->comment('Attribute1 for employee education')->nullable();
            $table->string('attribute2', 500)->comment('Attribute2 for employee education')->nullable();
            $table->string('attribute3', 500)->comment('Attribute3 for employee education')->nullable();
            $table->string('attribute4', 500)->comment('Attribute4 for employee education')->nullable();
            $table->string('attribute5', 500)->comment('Attribute5 for employee education')->nullable();
            $table->integer('status')->comment('Status of an  employee')->nullable();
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
        Schema::dropIfExists('hr_employee_edu_details');
    }
}
