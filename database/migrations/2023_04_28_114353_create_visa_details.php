<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisaDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visa_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Visa details');
            $table->bigInteger('passport_id')->unsigned()->comment('Foriegn key of passport')->nullable();     
            $table->foreign('passport_id')->references('id')->on('passport_details')->onDelete('CASCADE'); 
            $table->string('visa_no')->comment('Visa Number')->nullable();
            $table->string('type_visa_issued')->comment('type of visa issued')->nullable();
            $table->string('visa_issuing_authority')->comment('visa issuing authority')->nullable();
            $table->date('date_of_issue')->comment('date of issue')->nullable();
            $table->date('date_of_expiry')->comment('date of expiry')->nullable();
            $table->integer('created_by')->nullable()->comment('Created by');
            $table->integer('updated_by')->nullable()->comment('Updated by');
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
        Schema::dropIfExists('visa_details');
    }
}
