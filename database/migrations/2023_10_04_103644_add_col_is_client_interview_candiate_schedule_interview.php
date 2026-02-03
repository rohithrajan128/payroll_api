<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColIsClientInterviewCandiateScheduleInterview extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candiate_schedule_interview', function (Blueprint $table) {
            $table->integer('is_client_interview')->default(0)->after('interviewer_id')->comment('IS Client Interview?')->nullable();
            $table->string('client_name', 255)->after('is_client_interview')->comment('Client Name')->nullable();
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
