<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColDataTypeCandidateRecruitmentExperiance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->integer('total_experience_months')->comment('Relevent Experience of candidate')->nullable()->change();
            $table->integer('relevant_experience_months')->comment('Relevent Experience of candidate')->nullable()->change();
            $table->integer('relevant_experience')->comment('Relevent Experience of candidate')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
