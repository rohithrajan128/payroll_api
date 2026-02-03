<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->string('lead_type',50)->comment('Lead Type Cold or Warm')->nullable();
            $table->string('name',100)->comment('Lead Name')->nullable();
            $table->string('email', 255)->comment('Email of the Lead')->nullable();
            $table->string('phone_code', 5)->comment('Lead Phone Code')->nullable();
            $table->bigInteger('phone')->comment('Lead Phone Number')->nullable();
            $table->string('address', 255)->comment('Lead Address')->nullable();
            $table->string('city', 100)->comment('City of the Lead')->nullable();
            $table->string('state', 100)->comment('State of the Lead')->nullable();
            $table->string('country', 100)->comment('Country of the Lead')->nullable();
            $table->longText('description')->comment('Description for Lead')->nullable();
            $table->longText('comments')->comment('Commnets for Lead')->nullable();
            $table->string('region',100)->comment('Region for Lead')->nullable();
            $table->integer('company_size')->comment('Company Size for the Lead')->nullable();
            $table->string('industry_type', 100)->comment('Industry type for Lead')->nullable();
            $table->string('service_type', 100)->comment('Service Type for the Lead')->nullable();
            $table->string('currency', 50)->comment('Currency for the Lead')->nullable();
            $table->integer('deal_size')->comment('Deal Size for the Lead')->nullable();
            $table->string('status')->comment('Status for the Lead')->default(1)->nullable();
            $table->string('slug', 255)->comment('Unique slug to edit data')->nullable();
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
        Schema::dropIfExists('leads');
    }
}
