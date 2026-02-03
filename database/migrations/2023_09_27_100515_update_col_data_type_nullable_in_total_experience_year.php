<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColDataTypeNullableInTotalExperienceYear extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->integer('total_experience_year')->comment('Total Experience of candidate in Year')->nullable()->change();
            $table->string('candidate_travel_history')->comment('Candidate travel history')->nullable()->change();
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
