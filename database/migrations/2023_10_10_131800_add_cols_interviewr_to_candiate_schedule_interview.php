<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsInterviewrToCandiateScheduleInterview extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('candiate_schedule_interview', function (Blueprint $table) {
            $table->string('refered_by')->after('interviewer_id')->comment('Referred By')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('candiate_schedule_interview', function (Blueprint $table) {
            //
        });
    }
}
