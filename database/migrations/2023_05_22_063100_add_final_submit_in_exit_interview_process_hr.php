<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFinalSubmitInExitInterviewProcessHr extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exit_interview_process_hr', function (Blueprint $table) {
            $table->bigInteger('final_submit')->comment('|Final submitting by HR')->nullable()->default(0)->after('status'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exit_interview_process_hr', function (Blueprint $table) {
            //
        });
    }
}
