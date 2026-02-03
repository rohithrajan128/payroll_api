<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidateAppliedJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidate_applied_jobs', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->bigInteger('candidate_id')->unsigned()->comment('Candidate id')->nullable();
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->bigInteger('position_applied_for')->unsigned()->comment('Candidate position Applied for')->nullable();
            $table->foreign('position_applied_for')->references('id')->on('recruitment_jobs')->onDelete('CASCADE'); 
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('candidate_applied_jobs');
    }
}
