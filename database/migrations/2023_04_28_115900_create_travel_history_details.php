<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTravelHistoryDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('travel_history_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Visa details');
            $table->bigInteger('visa_no')->unsigned()->comment('Foriegn key of Visa')->nullable();     
            $table->foreign('visa_no')->references('id')->on('visa_details')->onDelete('CASCADE'); 
            $table->string('passport_no_or_issuing_auth')->comment('Passport no or issuing authority')->nullable();
            $table->string('visa_auth')->comment('visa authority')->nullable();
            $table->string('purpose_of_visit')->comment('purpose of visit')->nullable();
            $table->string('regions_visited')->comment('Regions visited')->nullable();
            $table->date('dept_date')->comment('departure date')->nullable();
            $table->date('date_of_arrival')->comment('date of arrival')->nullable();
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
        Schema::dropIfExists('travel_history_details');
    }
}
