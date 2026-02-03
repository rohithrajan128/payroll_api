<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidateInterviewStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidate_interview_status', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->unsignedBigInteger('candidate_id')->comment('foreign key for reruitment candidate table');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->bigInteger('job_id')->unsigned()->comment('Fk for candiate_schedule_interview')->nullable();
            $table->foreign('job_id')->references('id')->on('recruitment_jobs')->onDelete('CASCADE');
            $table->string('interview_status')->comment('Interview status of an Candidate')->nullable();
            $table->string('interview_status_comments', 500)->comment('Interview Status comments')->nullable();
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
        Schema::dropIfExists('candidate_interview_status');
    }
}
