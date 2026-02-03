<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColInterviewIdCandidateDocs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate_docs', function (Blueprint $table) {
        $table->bigInteger('interview_id')->unsigned()->comment('Fk for candiate_schedule_interview')->after('candidate_id')->nullable();
        $table->foreign('interview_id')->references('id')->on('candiate_schedule_interview')->onDelete('CASCADE'); 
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
