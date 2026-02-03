<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadLogCallsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_log_calls', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->string('status')->nullable()->comment('Call status');
            $table->string('type')->nullable()->comment('Call type');
            $table->string('mode')->nullable()->comment('Call mode');
            $table->string('purpose')->nullable()->comment('Call purpose');
            $table->string('link_to')->nullable()->comment('Link to');
            $table->unsignedBigInteger('lead_id')->nullable()->comment('Lead Id FK');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('CASCADE');
            $table->date('completed_date')->comment('Completed date')->nullable();
            $table->time('completed_time')->comment('Completed time')->nullable();
            $table->date('schedule_date')->comment('Schedule date')->nullable();
            $table->time('schedule_time')->comment('Schedule time')->nullable();
            $table->string('duration')->nullable()->comment('Call duration');
            $table->string('outcome')->nullable()->comment('Call outcome');
            $table->string('discussion',2000)->nullable()->comment('Call discussion');
            $table->string('reason',2000)->nullable()->comment('Call reason');
            $table->unsignedBigInteger('assigned_to')->nullable()->comment('Meeting assigned to');
            $table->foreign('assigned_to')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->integer('followup_call')->default(0)->nullable()->comment('Followup call (Yes/No)');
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
        Schema::dropIfExists('lead_log_calls');
    }
}
