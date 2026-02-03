<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpReferencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
 
  
 
    public function up()
    {
        Schema::create('hr_emp_references', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for references');

            $table->bigInteger('ref_emp_id')->comment('emp id of referred person')->nullable();
            $table->bigInteger('user_emp_id')->unsigned()->comment('fk from hr_employee')->nullable();
            $table->string('name')->comment('name of referred employee')->nullable();
            $table->string('position')->comment('referrer position')->nullable();
            $table->string('organisation')->comment('referrer is working in')->nullable();
            $table->bigInteger('contact_no')->comment('referrer contact number')->nullable();
            $table->bigInteger('pincode')->comment('pincode of referrer')->nullable();

            $table->string('city')->comment('city of referrer')->nullable();
            $table->string('state')->comment('state of referrer')->nullable();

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
        Schema::dropIfExists('hr_emp_references');
    }
}
