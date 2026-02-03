<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColomnsContactCodeInRecruitmentContacts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_contacts', function (Blueprint $table) {
            $table->integer('contact_no_code')->after('parent_id')->comment('contact number code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_contacts', function (Blueprint $table) {
            //
        });
    }
}
