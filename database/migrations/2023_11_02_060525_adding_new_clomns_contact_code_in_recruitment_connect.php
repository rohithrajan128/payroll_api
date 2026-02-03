<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewClomnsContactCodeInRecruitmentConnect extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_connect', function (Blueprint $table) {
            $table->integer('contact_no_code')->after('business_alias')->comment('contact number code')->nullable();
            $table->integer('contact_number_code')->after('contact_name')->comment('contact number code')->nullable();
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
