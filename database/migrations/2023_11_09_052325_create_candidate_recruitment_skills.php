<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidateRecruitmentSkills extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidate_recruitment_skills', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->unsignedBigInteger('candidate_id')->comment('foreign key for reruitment candidate table');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->string('skills' , 4000)->comment('candidate skills')->nullable();
            $table->string('proficiency')->comment('proficiency')->nullable();
            $table->integer('experience_in_years')->comment('Experience in Years')->nullable();
            $table->integer('experience_in_months')->comment('Experience in months')->nullable();
            $table->date('last_worked_on')->format('Y-m')->comment('last_used')->nullable();
            $table->integer('status')->default(1)->nullable()->comment('Status');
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
        Schema::dropIfExists('candidate_recruitment_skills');
    }
}
