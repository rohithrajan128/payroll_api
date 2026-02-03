<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpReferenceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_reference', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For emp reference');
            $table->bigInteger('emp_id')->unsigned()->comment('Employee Id for reference')->nullable();
            $table->string('name',50)->comment('Name for emp reference')->nullable();
            $table->string('position',100)->comment('Position for emp reference')->nullable();
            $table->string('organization',100)->comment('Organization for emp reference')->nullable();
            $table->bigInteger('mobile_no')->comment('Organization for emp reference')->nullable();
            $table->string('city',50)->comment('City for emp reference')->nullable();
            $table->string('state',50)->comment('State for emp reference')->nullable();
            $table->string('email_id',50)->comment('Email Id for emp reference')->nullable();
            $table->integer('pincod')->nullable()->comment('pincod for emp reference');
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
        Schema::dropIfExists('hr_emp_reference');
    }
}
