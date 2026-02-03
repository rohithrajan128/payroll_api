<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColToRecruitmentCandidatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_candidates', function (Blueprint $table) {
            $table->string('youtube', 200)->after('candidate_qualification')->comment('youtube')->nullable();
            $table->string('twitter', 200)->after('youtube')->comment('twitter')->nullable();
            $table->string('instagram', 200)->after('twitter')->comment('instagram')->nullable();
            $table->string('facebook', 200)->after('instagram')->comment('facebook')->nullable();
            $table->string('website', 200)->after('facebook')->comment('website')->nullable();
            $table->string('linkedin', 200)->after('website')->comment('linkedin')->nullable();
            $table->string('country_code', 100)->after('linkedin')->comment('Country Code')->nullable();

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
