<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsToRecruitmentJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            $table->string('client', 255)->after('description')->comment('Name of the client')->nullable();
            $table->string('salary_range', 255)->after('client')->comment('Salary Range')->nullable();
            $table->string('work_location', 255)->after('salary_range')->comment('Work Location')->nullable();
            $table->string('experience_years', 255)->after('work_location')->comment('Experience in Years')->nullable();
            $table->string('job_type', 255)->after('experience_years')->comment('Job Type')->nullable();
            $table->string('work_mode', 255)->after('job_type')->comment('Work Mode')->nullable();
            $table->longText('description')->change();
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
            
        });
    }
}
