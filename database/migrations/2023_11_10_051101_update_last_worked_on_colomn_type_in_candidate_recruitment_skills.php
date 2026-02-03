<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLastWorkedOnColomnTypeInCandidateRecruitmentSkills extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate_recruitment_skills', function (Blueprint $table) {
            $table->string('last_worked_on')->comment('last_used')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('candidate_recruitment_skills', function (Blueprint $table) {
            //
        });
    }
}
