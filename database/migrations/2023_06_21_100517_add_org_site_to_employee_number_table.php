<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrgSiteToEmployeeNumberTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_number', function (Blueprint $table) {
            $table->bigInteger('org_id')->after('employee_type')->unsigned()->comment('Organisation Id')->nullable();
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
            $table->bigInteger('site_id')->after('employee_type')->unsigned()->comment('Site Id')->nullable();
            $table->foreign('site_id')->after('org_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_number', function (Blueprint $table) {
            //
        });
    }
}
