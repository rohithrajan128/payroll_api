<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentCandidatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitment_candidates', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID recruitment candidate');
            $table->string('name', 255)->comment('Candidate  name')->nullable();
            $table->string('email', 155)->comment('Candidate Email ID')->unique();
            $table->string('mobile', 25)->comment('Mobile number')->nullable();
            $table->string('position_applied_for', 255)->comment('Candidate position Applied for ')->nullable();
            $table->json('candidate_skills')->comment('Candidate skills')->nullable();
            $table->string('current_company', 255)->comment('Current Company of a Candidate')->nullable();
            $table->string('current_location', 500)->comment('Current Company location of a Candidate')->nullable();
            $table->string('total_experience', 100)->comment('Experience of candidate')->nullable();
            $table->string('relevant_experience', 100)->comment('Relevent Experience of candidate')->nullable();
            $table->string('current_ctc', 100)->comment('Current CTC of candidate ')->nullable();
            $table->string('expected_ctc', 100)->comment('Expected CTC  of candidate')->nullable();
            $table->string('notice_period', 150)->comment('notice period of an  candidate')->nullable();
            $table->string('willing_to_travel', 255)->comment('Candidate is ready to relocate')->nullable();
            $table->string('passport_expiry', 255)->comment('Candidates passport expairy date ')->nullable();
            $table->longText('candidate_queries', 255)->comment('Candidates Queries ')->nullable();
            $table->string('status', 255)->comment('Candidates Queries ')->nullable();
            $table->string('slug', 255)->comment('Unique slug to edit data')->nullable();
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
        Schema::dropIfExists('recruitment_candidates');
    }
}
