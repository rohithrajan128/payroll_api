<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkHrEmployeeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_employee', function (Blueprint $table) {
            $table->foreign('maritalstatus_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('division_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('emp_type')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('designation_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('nationality_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('religion_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('caste_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->foreign('blood_group')->references('id')->on('lookups')->onDelete('CASCADE');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
