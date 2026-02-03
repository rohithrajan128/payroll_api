<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFndOrgSiteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fnd_org_site', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('primary key');
            $table->bigInteger('org_id')->unsigned()->comment('Unique id for the org')->nullable();
            $table->bigInteger('site_id')->unsigned()->comment('Siteid for the org')->nullable();
            $table->bigInteger('purpose_id')->unsigned()->comment('Purposeid for the org')->nullable();
            $table->integer('status')->nullable()->comment('Status for this Org');
            $table->string('modifiable', 1)->nullable()->comment('It is indicates Modifiable');
            $table->string('deleted', 1)->comment('It is indicates Deleted')->nullable();
            $table->string('attribute1', 500)->comment('Attribute1 for this org')->nullable();
            $table->string('attribute2', 500)->comment('Attribute2 for this org')->nullable();
            $table->string('attribute3', 500)->comment('Attribute3 for this org')->nullable();
            $table->string('attribute4', 500)->comment('Attribute4 for this org')->nullable();
            $table->string('attribute5', 500)->comment('Attribute5 for this org')->nullable();
            $table->string('column1', 20)->comment('It is indicates Column1')->nullable();
            $table->string('primary_flag', 1)->comment('This is the primary site among mutiple sites.')->nullable();
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fnd_org_site');
    }
}
