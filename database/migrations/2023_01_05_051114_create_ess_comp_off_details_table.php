<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEssCompOffDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ess_comp_off_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('The unique id of the record');
            $table->bigInteger('emp_id')->unsigned()->comment('Unique empid for the employee')->nullable();
            $table->integer('status')->nullable()->comment('Status of the comp off');
            $table->date('from_date')->comment('From Date for comp off')->nullable();
            $table->date('to_date')->comment('To Date for comp off')->nullable();
            $table->string('comp_off_type',50)->comment('Type of the Comp off leave')->nullable();
            $table->string('description', 250)->comment('Describtion off the leave');
            $table->string('adjust_comp_off_leave', 100)->comment('Adjust comp off leave');
            $table->bigInteger('approved_id')->unsigned()->comment('Approve id for the employee')->nullable();
            $table->string('comments', 500)->comment('Comments for Comp off');
            $table->string('comments_for_cancel_comp', 500)->comment('Comments for cancel compoff apliication.');
            $table->string('status_off_leave', 20)->comment('Status of the compoff leave ');
            $table->string('day_limit', 4)->comment('Day limit of the compoff leave ');
            $table->string('end_day_limit', 4)->comment('End day limit of the compoff leave ');
            $table->integer('leave_total')->nullable()->comment('Totale leaves for this comp off');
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
        Schema::dropIfExists('ess_comp_off_details');
    }
}
