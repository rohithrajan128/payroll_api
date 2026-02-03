<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentContacts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitment_contacts', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Recruitment Contacts');
            $table->integer('parent_id')->nullable()->default(0)->comment('Parent ID of child details');
            $table->string('company_name')->comment('Company Name')->nullable();
            $table->string('service_provide')->comment('Service Provide')->nullable();
            $table->bigInteger('contact_no')->comment('Contact Number')->nullable();
            $table->string('address')->comment('Address')->nullable();
            $table->string('name')->comment('Name')->nullable();
            $table->string('email')->comment('Email')->nullable();
            $table->bigInteger('mobile_no')->comment('Mobile Number')->nullable();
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
        Schema::dropIfExists('recruitment_contacts');
    }
}
