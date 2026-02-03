<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContactDetailsColomnsRecruitmentConnect extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_connect', function (Blueprint $table) {
            $table->string('contact_name')->after('salutation')->comment('Contact Name')->nullable();
            $table->bigInteger('contact_number')->after('contact_name')->comment('Contact Number')->nullable();
            $table->string('contact_email')->after('contact_number')->comment('Contact Email')->nullable();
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
