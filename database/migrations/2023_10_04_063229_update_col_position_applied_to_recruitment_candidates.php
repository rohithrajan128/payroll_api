<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColPositionAppliedToRecruitmentCandidates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->bigInteger('position_applied_for')->unsigned()->comment('Candidate position Applied for')->nullable()->change();
            $table->foreign('position_applied_for')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->integer('status')->default(1)->comment('Status ')->nullable()->change();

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
