<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColLinkToLeadTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lead_followup', function (Blueprint $table) {
            $table->string('link_to')->after('slug')->comment('Linked to (Lead, contact etc,)')->nullable();
        });
        Schema::table('lead_meetings', function (Blueprint $table) {
            $table->string('link_to')->after('completion_status')->comment('Linked to (Lead, contact etc,)')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lead_tables', function (Blueprint $table) {
            //
        });
    }
}
