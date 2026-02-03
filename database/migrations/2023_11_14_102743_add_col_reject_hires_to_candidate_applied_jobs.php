<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColRejectHiresToCandidateAppliedJobs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate_applied_jobs', function (Blueprint $table) {
            $table->string('reject_hired_comments',500)->comment('Reject/Hire comments')->nullable()->after('job_status');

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
