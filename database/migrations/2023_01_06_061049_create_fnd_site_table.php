<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFndSiteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fnd_site', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('primary key');
            $table->string('shortname')->comment('shortname for this site');
            $table->string('description', 500)->comment('Description for this site');
            $table->string('address1', 500)->nullable()->comment('Address1 for this site');
            $table->string('address2', 500)->nullable()->comment('Address2 for this site');
            $table->string('address3', 500)->nullable()->comment('Address3 for this site');
            $table->integer('state')->nullable()->comment('State for this site');
            $table->integer('city')->nullable()->comment('city of the state');
            $table->integer('country')->nullable()->comment('Country of the paticular site');
            $table->string('postcode', 100)->nullable()->comment('Postcode of the paticular county');
            $table->string('phone', 100)->nullable()->comment('Phone number of the paticular site');
            $table->string('email', 100)->nullable()->comment('Email of the paticular site');
            $table->string('website', 100)->nullable()->comment('Website of the paticular site');
            $table->string('latitude', 100)->nullable()->comment('Latitude of the paticular site');
            $table->string('longitude', 100)->nullable()->comment('Longitude of the paticular site');
            $table->integer('status')->nullable()->comment('Status for this site');
            $table->string('modifiable', 1)->nullable()->comment('It is indicates Modifiable');
            $table->string('deleted', 1)->comment('It is indicates Deleted')->nullable();
            $table->string('attribute1', 500)->comment('Attribute1 for this site')->nullable();
            $table->string('attribute2', 500)->comment('Attribute2 for this site')->nullable();
            $table->string('attribute3', 500)->comment('Attribute3 for this site')->nullable();
            $table->string('attribute4', 500)->comment('Attribute4 for this site')->nullable();
            $table->string('attribute5', 500)->comment('Attribute5 for this site')->nullable();
            $table->string('addr_location', 500)->comment('This fild is used to store longitude and latitude in spatial data')->nullable();
            $table->string('sdo_geometry', 500)->comment('sdo geometry for this site')->nullable();
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
            $table->string('slug', 1000)->comment('Uniquely generated slug for site');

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
        Schema::dropIfExists('fnd_site');
    }
}
