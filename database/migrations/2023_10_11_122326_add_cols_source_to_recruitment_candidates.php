<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsSourceToRecruitmentCandidates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->string('source_type',255)->after('jobs')->comment('Source Type')->nullable();
            $table->string('source_data',255)->after('source_type')->comment('Source Data')->nullable();
            $table->string('emp_type_looking',255)->comment('Type of job looking for ')->nullable();
            $table->date('lastworking_days')->after('emp_type_looking')->comment('Source Data')->nullable();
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
         
        });
    }
}
