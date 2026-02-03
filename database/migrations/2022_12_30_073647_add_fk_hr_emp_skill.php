<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkHrEmpSkill extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_skill', function (Blueprint $table) {
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE'); 
            $table->foreign('skill_header_id')->references('id')->on('lookups')->onDelete('CASCADE'); 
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
