<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignManagerEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_manager_employee', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for assign maneger table');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the Employee')->nullable();
            $table->bigInteger('manager_id')->unsigned()->comment('Fk for the Employee')->nullable();
            $table->date('start_date')->comment('Start date where manager os assigned to an employee')->nullable();
            $table->date('end_date')->comment('End date for a manager')->nullable();
            $table->Integer('is_primary')->comment('Primary Manager or Not')->nullable();
            $table->Integer('status')->comment('status')->nullable();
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
        Schema::dropIfExists('assign_manager_employee');
    }
}
