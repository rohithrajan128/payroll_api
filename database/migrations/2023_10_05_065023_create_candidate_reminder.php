<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidateReminder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidate_reminder', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->bigInteger('candidate_id')->unsigned()->comment('Candidate id')->nullable();
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->string('title', 255)->comment('Title for candidate remiander')->nullable();
            $table->string('description', 1000)->comment('Description for candidate remiander')->nullable();
            $table->date('remainder_date')->comment('Remainder  date ')->nullable();
            $table->time('remainder_time')->comment('Remainder date ')->nullable();
            $table->string('slug', 255)->comment('Unique slug to edit data')->nullable();
            $table->string('status')->comment('Status')->default(1)->nullable();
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
        Schema::dropIfExists('candidate_remainder');
    }
}
