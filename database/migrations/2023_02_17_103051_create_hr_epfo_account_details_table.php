<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEpfoAccountDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_epfo_account_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Account Details');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->string('epfo_number')->comment('EPFO Number of an Employee')->nullable();
            $table->integer('uan')->comment('UAN Number of an Employee')->nullable();
            $table->date('epfo_joining_date')->comment('EPFO Joining date of an Employee')->nullable();
            $table->date('epfo_end_date')->comment('EPFO End date of an Employee')->nullable();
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
        Schema::dropIfExists('hr_epfo_account_details');
    }
}
