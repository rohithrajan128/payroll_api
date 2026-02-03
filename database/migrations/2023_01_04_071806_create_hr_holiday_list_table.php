<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrHolidayListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_holiday_list', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For hr holiday list');
            $table->bigInteger('master_id')->unsigned()->comment('Unique master id for holiday list.')->nullable();
            $table->bigInteger('site_id')->unsigned()->comment('Unique location id for holiday list')->nullable();
            $table->string('list_name', 100)->comment('List name for the holiday list.')->nullable();
            $table->string('remarks', 500)->comment('Description for the holiday list.')->nullable();
            $table->string('description', 500)->comment('Description of holiday.')->nullable();
            $table->string('org_site', 100)->comment('List of org site')->nullable();
            $table->string('holiday_type', 50)->default('N')->comment('Type of holiday')->nullable();
            $table->date('from_date')->comment('From Date for holiday')->nullable();
            $table->string('slug', 1000)->comment('Uniquely generated slug for holiday');

            $table->date('to_date')->comment('To Date for holiday')->nullable();
            $table->integer('created_by')->nullable()->comment('Created User Data');
            $table->integer('updated_by')->nullable()->comment('Updated User Data');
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
        Schema::dropIfExists('hr_holiday_list');
    }
}
