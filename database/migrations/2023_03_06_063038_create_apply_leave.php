<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyLeave extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_leave', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for leave application');
            $table->integer('special_leave')->comment('is special leave')->nullable()->default(1);
            $table->integer('leave_type')->comment('Leave type')->nullable();
            $table->integer('alt_phone_no')->comment('Alternate phone number')->nullable();
            $table->date('start_date')->comment('start date')->nullable();
            $table->date('end_date')->comment('end date')->nullable();
            $table->string('start_date_day_type')->comment('Day type of start date')->nullable();
            $table->string('end_date_day_type')->comment('Day type of end date')->nullable();
            $table->string('details')->comment('leave details')->nullable();
            $table->integer('status')->comment('Status for Leave')->nullable();
            $table->string('document')->comment('Document of leave reason')->nullable();
            $table->integer('relation_type')->comment('Relation ship type')->nullable();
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
        Schema::dropIfExists('apply_leave');
    }
}
