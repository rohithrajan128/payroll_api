<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColConnectCandidateId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lead_followup', function (Blueprint $table) {
            $table->unsignedBigInteger('candidate_id')->after('lead_id')->nullable()->comment('foreign key for recruitment candidate table');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('SET NULL');

            $table->unsignedBigInteger('connect_id')->after('lead_id')->nullable()->comment('foreign key for recruitment connect table');
            $table->foreign('connect_id')->references('id')->on('recruitment_connect')->onDelete('SET NULL');
        });

        Schema::table('lead_meetings', function (Blueprint $table) {
            $table->unsignedBigInteger('candidate_id')->after('lead_id')->nullable()->comment('foreign key for recruitment candidate table');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('SET NULL');

            $table->unsignedBigInteger('connect_id')->after('lead_id')->nullable()->comment('foreign key for recruitment connect table');
            $table->foreign('connect_id')->references('id')->on('recruitment_connect')->onDelete('SET NULL');
        });

        Schema::table('lead_log_calls', function (Blueprint $table) {
            $table->unsignedBigInteger('candidate_id')->after('lead_id')->nullable()->comment('foreign key for recruitment candidate table');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('SET NULL');

            $table->unsignedBigInteger('connect_id')->after('lead_id')->nullable()->comment('foreign key for recruitment connect table');
            $table->foreign('connect_id')->references('id')->on('recruitment_connect')->onDelete('SET NULL');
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
