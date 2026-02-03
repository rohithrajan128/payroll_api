<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePostionAppliedToRecruitmentCandidates extends Migration
{
 /**
  * Run the migrations.
  *
  * @return void
  */
 public function up()
 {
  Schema::table('recruitment_candidates', function (Blueprint $table) {
   $table->dropForeign(['position_applied_for']);
  
   $table->foreign('position_applied_for')->references('id')->on('recruitment_jobs')->onDelete('CASCADE');
  });
 }

 /**
  * Reverse the migrations.
  *
  * @return void
  */
 public function down()
 {
  Schema::table('recruitment_candidates', function (Blueprint $table) {
   //
  });
 }
}
