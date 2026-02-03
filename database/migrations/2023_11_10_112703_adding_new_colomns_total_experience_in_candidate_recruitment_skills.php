<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColomnsTotalExperienceInCandidateRecruitmentSkills extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate_recruitment_skills', function (Blueprint $table) {
            $table->string('total_experience')->after('experience_in_years')->comment('Total experience in words')->nullable();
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
