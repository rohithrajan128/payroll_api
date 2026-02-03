<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePassportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('passport_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for passport details');
            $table->string('passport_no')->comment('passport number')->nullable();
            $table->string('issuing_authority')->comment('issuing authority')->nullable();
            $table->date('date_of_issue')->comment('date of issue')->nullable();
            $table->date('date_of_expiry')->comment('date of expiry')->nullable();
            $table->string('place_of_issue')->comment('place of issue')->nullable();
            $table->string('document_status')->comment('document status')->nullable();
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
        Schema::dropIfExists('passport_details');
    }
}
