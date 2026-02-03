<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableHrEmpAddressChangeCountryAndState extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_address', function (Blueprint $table) {
            $table->bigInteger('country')->comment('country')->nullable()->change();
            $table->bigInteger('state')->comment('state')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_emp_address', function (Blueprint $table) {
            //
        });
    }
}
