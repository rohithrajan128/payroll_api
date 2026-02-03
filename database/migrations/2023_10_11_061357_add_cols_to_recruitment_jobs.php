<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsToRecruitmentJobs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            $table->date('job_start_date')->after('client')->comment('Start date of the jobs')->nullable();
            $table->date('job_end_date')->after('job_start_date')->comment('End date of the jobs')->nullable();
            $table->unsignedBigInteger('recruiter_id')->comment('Recruiter id')->after('job_end_date')->nullable();
            $table->foreign('recruiter_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->unsignedBigInteger('hiring_manager_id')->comment('Hiring manager id')->nullable()->after('recruiter_id');
            $table->foreign('hiring_manager_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            //
        });
    }
}
