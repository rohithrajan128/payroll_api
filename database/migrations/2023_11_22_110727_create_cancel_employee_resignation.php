<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCancelEmployeeResignation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cancel_employee_resignation', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->unsignedBigInteger('emp_id')->nullable()->comment('employee ID');
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->integer('no_of_times_cancelled')->comment('no of times cancelled')->nullable();
            $table->string('remark',2000)->comment('Remark')->nullable();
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
        Schema::dropIfExists('cancel_employee_resignation');
    }
}
