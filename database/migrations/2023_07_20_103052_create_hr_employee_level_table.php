<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmployeeLevelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_employee_level', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('org_id')->unsigned()->comment('Organisation of an employee')->nullable();
            $table->bigInteger('site_id')->unsigned()->comment('Organisation  site of an employee')->nullable();
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('cascade');
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
            $table->string('level')->comment('Level Title')->nullable();
            $table->string('level_description',500)->comment('Level  description')->nullable();
            $table->string('slug')->comment('Slug for emp_level')->nullable();
            $table->integer('status')->default(1)->comment('Statu of employee')->nullable();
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
        Schema::dropIfExists('emp_level');
    }
}
