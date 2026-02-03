<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeNumberTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_number', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Account Details');
            $table->string('employee_type')->comment('Employee Type')->nullable();
            $table->string('employee_auto_gen_name')->comment('Employee Auto Generated Name')->nullable();
            $table->integer('employee_no_limit')->comment('Number of limit')->nullable();
            $table->integer('status')->default(1)->nullable()->comment('Status of the record');
            $table->string('slug',1000)->comment('uniquely generated slug')->nullable();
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
        Schema::dropIfExists('employee_number');
    }
}
