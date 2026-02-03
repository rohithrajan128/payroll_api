<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsInterviewToCandiateScheduleInterview extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candiate_schedule_interview', function (Blueprint $table) {
            $table->string('interview_duration')->after('interview_time')->comment('Interview Duration ')->nullable();
            $table->string('interview_format')->after('interview_type')->comment('Interview Format')->nullable();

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
