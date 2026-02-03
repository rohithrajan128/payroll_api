<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrgSiteToLookupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lookups', function (Blueprint $table) {
            $table->bigInteger('org_id')->after('parent_id')->unsigned()->comment('Organisation Id')->nullable();
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
            $table->bigInteger('site_id')->after('org_id')->unsigned()->comment('Site Id')->nullable();
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lookups', function (Blueprint $table) {
            //
        });
    }
}
