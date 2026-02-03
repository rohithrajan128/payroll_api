<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganisationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organisation', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('primary key');
            $table->string('org_name')->comment('Organisation name');
            $table->string('org_email')->comment('Organisation Email');
            $table->string('mobile', 15)->comment('Organisation contact No');
            $table->string('description')->comment('Organisation Description');
            $table->string('country')->comment('Organisation country');
            $table->string('state')->comment('Organisation state');
            $table->string('city')->comment('Organisation city');
            $table->string('address')->comment('Organisation Address');
            $table->string('image_url')->nullable()->comment('Organisation Image');
            $table->integer('postcode')->comment('Organisation postcode');
            $table->string('website')->nullable()->comment('Organisation website');
            $table->string('facebook')->nullable()->comment('Organisation facebook');
            $table->string('twitter')->nullable()->comment('Organisation twitter');
            $table->string('youtube')->nullable()->comment('Organisation youtube');
            $table->string('instagram')->nullable()->comment('Organisation instagram');
            $table->string('linkedin')->nullable()->comment('Organisation linkedin');
            $table->integer('status')->default(1)->nullable()->comment('Organisation status');
            $table->string('slug',1000)->comment('uniquely generated slug for organisation');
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
        Schema::dropIfExists('organisation');
    }
}
