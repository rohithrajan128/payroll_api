<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('notes_by')->unsigned()->nullable()->comment('ID of the user');
            $table->foreign('notes_by')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->bigInteger('candidate_id')->unsigned()->comment('Notes linked to the user');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->bigInteger('job_id')->unsigned()->nullable()->comment('job id of the linked_user_id');
            $table->foreign('job_id')->references('id')->on('recruitment_jobs')->onDelete('CASCADE');
            $table->longText('description')->nullable()->comment('Notes Description');
            $table->integer('status')->default(1)->comment('Status for the notes is active');
            $table->string('slug', 1000)->comment('Uniquely generated slug for Notes');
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
        Schema::dropIfExists('notes');
    }
}
