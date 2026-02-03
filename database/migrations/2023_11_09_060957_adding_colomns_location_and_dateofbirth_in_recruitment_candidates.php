<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingColomnsLocationAndDateofbirthInRecruitmentCandidates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->string('preffered_location')->after('current_designation')->comment('preffered_location')->nullable();
            $table->string('nationality')->after('preffered_location')->comment('Nationality  ')->nullable();
            $table->date('date_of_birth')->after('nationality')->comment('Date of Birth ')->nullable();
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
