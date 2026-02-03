<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpLanguagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::create('hr_emp_languages', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for languages known');
            $table->string('language')->comment('Languages known')->nullable();
            $table->bigInteger('emp_id')->unsigned()->comment('fk from hr_employee')->nullable();
            $table->integer('read')->default(1)->comment('able to read')->nullable();
            $table->integer('write')->default(1)->comment('able to write')->nullable();
            $table->integer('speak')->default(1)->comment('able to speak')->nullable();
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
        Schema::dropIfExists('hr_emp_languages');
    }
}
