<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColLevelIdEmpDesignation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_designation', function (Blueprint $table) {
            $table->bigInteger('level_id')->unsigned()->comment('level for the designation')->nullable()->after('designation_description');
            $table->foreign('level_id')->references('id')->on('hr_employee_level')->onDelete('cascade');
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
