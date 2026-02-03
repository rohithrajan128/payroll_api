<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitment_jobs', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for job table');
            $table->string('job_title',255)->comment('Designation  Title')->nullable();
            $table->string('descriprion',500)->comment('Designation  description')->nullable();
            $table->integer('no_of_vacancies')->nullable()->comment('No of vacancies for job');
            $table->integer('status')->comment('Status of the Job')->nullable();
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
        Schema::dropIfExists('recruitment_jobs');
    }
}
