<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFkFndOrgSiteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fnd_org_site', function (Blueprint $table) {
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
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
        //
    }
}
