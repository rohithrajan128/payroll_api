<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpEsicDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emp_esic_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Employee ESIC details');
            $table->bigInteger('emp_id')->unsigned()->comment('employee id')->nullable();
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->string('esic_no',255)->comment('Esic number of an registered emp no')->nullable();
            $table->date('date_of_reg_no')->comment('Date of Register Number of an employee')->nullable();
            $table->integer('status')->nullable()->comment('Status of an employee esic details')->nullable();;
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
        Schema::dropIfExists('emp_esic_details');
    }
}
