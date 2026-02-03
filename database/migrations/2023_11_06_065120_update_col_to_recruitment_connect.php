<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColToRecruitmentConnect extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_connect', function (Blueprint $table) {
            $table->string('country',500)->nullable()->change();
            $table->string('state',500)->nullable()->change();
            $table->string('city',500)->nullable()->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_connect', function (Blueprint $table) {
            //
        });
    }
}
