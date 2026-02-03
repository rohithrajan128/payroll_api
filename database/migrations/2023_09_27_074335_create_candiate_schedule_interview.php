<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandiateScheduleInterview extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candiate_schedule_interview', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Candidate Document Upload');
            $table->bigInteger('org_id')->unsigned()->comment('Organisation Id')->nullable();
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
            $table->bigInteger('site_id')->unsigned()->comment('Site Id')->nullable();
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
            $table->bigInteger('job_id')->unsigned()->comment('Job Id')->nullable();
            $table->foreign('job_id')->references('id')->on('recruitment_jobs')->onDelete('CASCADE');
            $table->bigInteger('candidate_id')->unsigned()->comment('Candidate ID FK')->nullable();
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->date('interview_date')->comment('Interview date ')->nullable();
            $table->time('interview_time')->comment('Interview date ')->nullable();
            $table->string('interview_type')->comment('Interview Type ')->nullable();
            $table->bigInteger('interviewer_id')->unsigned()->comment('Interviewer Id')->nullable();
            $table->foreign('interviewer_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->longText('comments')->comment('Comments of an Interviewer')->nullable();
            $table->string('interview_status')->comment('Interview status of an Candidate')->nullable();
            $table->string('slug', 255)->comment('Unique slug to edit data')->nullable();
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
        Schema::dropIfExists('candiate_schedule_interview');
    }
}
