<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsToCandidateAppliedJobs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate_applied_jobs', function (Blueprint $table) {
            $table->string('job_status',255)->after('position_applied_for')->comment('Candidate Job Status')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('candidate_applied_jobs', function (Blueprint $table) {
            //
        });
    }
}
