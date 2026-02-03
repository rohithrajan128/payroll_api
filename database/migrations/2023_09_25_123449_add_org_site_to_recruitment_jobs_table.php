<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrgSiteToRecruitmentJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            $table->bigInteger('org_id')->after('no_of_vacancies')->unsigned()->comment('Organisation Id')->nullable();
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
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            //
        });
    }
}
