<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpJobProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_job_projects', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk of hr_employee')->nullable();
            $table->bigInteger('job_id')->unsigned()->comment('Fk of Job')->nullable();
            $table->string('project_name',300)->comment('Name of the project')->nullable();
            $table->integer('team_size')->comment('Team Size')->nullable();
            $table->string('client',300)->comment('Client details like name')->nullable();
            $table->string('database',200)->comment('Database for the project')->nullable();
            $table->string('environment',200)->comment('Environment')->nullable();
            $table->date('start_date')->comment('Start date of the project')->nullable();
            $table->date('end_date')->comment('End date of the project')->nullable();
            $table->string('description',4000)->comment('Description related to projects')->nullable();
            $table->string('roles',4000)->comment('Roles related to projects')->nullable();
            $table->string('technologies',4000)->comment('Technologies related to projects')->nullable();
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
        Schema::dropIfExists('hr_emp_job_projects');
    }
}
