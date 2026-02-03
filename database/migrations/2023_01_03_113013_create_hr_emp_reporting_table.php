<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpReportingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_reporting', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For emp reporting');
            $table->bigInteger('emp_id')->unsigned()->comment('Employee  Id for reporting')->nullable();
            $table->bigInteger('type_id')->unsigned()->comment('Type Id for reporting')->nullable();
            $table->bigInteger('employee_id')->unsigned()->comment('Unique empid for emp reporting')->nullable();
            $table->bigInteger('project_id')->unsigned()->comment('project id for emp reporting')->nullable();
            $table->string('primary',1)->comment('Primary for emp reporting')->nullable();
            $table->integer('status')->comment('status for emp reporting')->nullable();
            $table->string('modifiable',1)->comment('Is this reporting  modifiable?.')->nullable();
            $table->string('deleted',1)->comment('Is this reporting deleted?.')->nullable();
            $table->string('source',100)->comment('Source for emp reporting')->nullable();
            $table->string('attribute1',500)->comment('Attribute1 of the reporting')->nullable();
            $table->string('attribute2',500)->comment('Attribute2 of the reporting')->nullable();
            $table->string('attribute3',500)->comment('Attribute3 of the reporting')->nullable();
            $table->string('attribute4',500)->comment('Attribute4 of the reporting')->nullable();
            $table->string('attribute5',500)->comment('Attribute5 of the reporting')->nullable();
            $table->date('satrt_date')->comment('Startdate for emp reporting')->nullable();
            $table->date('end_date')->comment('End date for emp reporting')->nullable();
            $table->integer('created_by')->nullable()->comment('Created User');
            $table->integer('updated_by')->nullable()->comment('Updated User');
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
        Schema::dropIfExists('hr_emp_reporting');
    }
}
