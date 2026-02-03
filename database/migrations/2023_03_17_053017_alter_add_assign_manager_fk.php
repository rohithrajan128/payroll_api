<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAddAssignManagerFk extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        Schema::table('assign_manager_employee', function (Blueprint $table) {
          $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
          $table->foreign('manager_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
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
