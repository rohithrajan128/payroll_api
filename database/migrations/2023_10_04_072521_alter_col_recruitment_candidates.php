<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColRecruitmentCandidates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) { 
            $table->string('email', 100)->nullable()->change();
            $table->string('candidate_qualification', 255)->nullable()->change();
            $table->string('courses', 255)->nullable()->change();
            $table->string('marital_status', 255)->nullable()->change();
            $table->string('candidate_visa', 500)->nullable()->change();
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
