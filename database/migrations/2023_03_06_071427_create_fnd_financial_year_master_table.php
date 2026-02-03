<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFndFinancialYearMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fnd_financial_year_master', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Financial year');
            $table->string('financial_year', 100)->comment('Financial year literal')->nullable();
            $table->date('start_date')->comment('Start Date of the Financial Year')->nullable();
            $table->date('end_date')->comment('End Date of the Financial Year')->nullable();
            $table->integer('status')->comment('Status of the Financial Year. It will be either
            "Open" or "Closed" ')->nullable();
            $table->integer('current_fiscal')->comment('Is Curent Fincancial Year')->default(1)->nullable();
            $table->integer('created_by')->nullable()->comment('The record creation date of this financial year');
            $table->integer('updated_by')->nullable()->comment('The record ipdation date of this financial year');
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
        Schema::dropIfExists('fnd_financial_year_master');
    }
}
