<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidateDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidate_docs', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Candidate Document Upload');
            $table->bigInteger('candidate_id')->unsigned()->comment('Fk for the Candidate Profile')->nullable();
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->string('filename', 255)->comment('File Name')->nullable();
            $table->string('file_url', 200)->comment('File URL')->nullable();
            $table->string('mimetype', 255)->comment('Mime Type')->nullable();
            $table->integer('status')->comment('Status of candidate docs')->nullable();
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
        Schema::dropIfExists('candidate_docs');
    }
}
