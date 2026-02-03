<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentConnect extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitment_connect', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for  Connect');
            $table->string('connect_type')->comment('Connect Type')->nullable();
            $table->string('business_name')->comment('Business name')->nullable();
            $table->string('business_alias')->comment('Business alias')->nullable();
            $table->bigInteger('contact_no')->comment('Contact Number')->nullable();
            $table->string('email')->comment('Email ID')->nullable();
            $table->string('country')->comment('country')->nullable();
            $table->string('state')->comment('state')->nullable();
            $table->string('city')->comment('city')->nullable();
            $table->string('post_code')->comment('postal code')->nullable();
            $table->string('address',2000)->comment('Address')->nullable();
            $table->json('service_offered')->comment('Service Offered')->nullable();
            $table->string('business_gstin')->comment('business GSTIN')->nullable();
            $table->string('business_pan')->comment('business pan number')->nullable();
            $table->string('linkedin')->nullable()->comment('linkedin');
            $table->string('skype')->nullable()->comment('skype');
            $table->string('facebook')->nullable()->comment('facebook');
            $table->string('twitter')->nullable()->comment('twitter');
            $table->string('website')->nullable()->comment('website');
            $table->integer('status')->default(1)->nullable()->comment('status');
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
        Schema::dropIfExists('recruitment_connect');
    }
}
