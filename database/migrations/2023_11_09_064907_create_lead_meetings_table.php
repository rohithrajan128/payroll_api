<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadMeetingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_meetings', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->string('title')->nullable()->comment('Meeting title');
            $table->date('start_date')->comment('Start date')->nullable();
            $table->time('start_time')->comment('Start time')->nullable();
            $table->string('duration')->nullable()->comment('Meeting duration');
            $table->integer('is_all_day')->default(0)->nullable()->comment('Is all day?');
            $table->unsignedBigInteger('assigned_to')->nullable()->comment('Meeting assigned to');
            $table->foreign('assigned_to')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->json('participants')->comment('Meeting participants')->nullable();
            $table->unsignedBigInteger('lead_id')->comment('Lead Id FK');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('CASCADE');
            $table->string('location')->nullable()->comment('Meeting location');
            $table->string('comment', 2000)->nullable()->comment('comment');
            $table->string('remind_me')->default('None')->nullable()->comment('Remind me status');
            $table->date('custom_date')->comment('Custom date')->nullable();
            $table->time('custom_time')->comment('Custom time')->nullable();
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
        Schema::dropIfExists('lead_meetings');
    }
}
