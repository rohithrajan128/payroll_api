<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsToRecruitmentCandidates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->double('total_experience_year')->after('current_location')->comment('Candidate total experience in years')->nullable();
            $table->string('total_experience_months')->after('total_experience_year')->comment('Candidate total experience in months')->nullable();
            $table->string('candidate_qualification')->after('total_experience_months')->comment('Candidate higest education')->nullable();
            $table->string('courses')->after('candidate_qualification')->comment('Candidate selcted courses ')->nullable();
            $table->string('marital_status')->after('courses')->comment('Candidate marital status')->nullable();
            $table->string('candidate_travel_history',1000)->after('marital_status')->comment('Candidate travel history')->nullable();
            $table->string('candidate_visa',500)->after('candidate_travel_history')->comment('Candidate visa details')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            //
        });
    }
}
