<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterIsPrimaryInAssignManagerEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_manager_employee', function (Blueprint $table) {
            $table->Integer('is_primary')->comment('Primary Manager or Not')->default(1)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_manager_employee', function (Blueprint $table) {
            //
        });
    }
}
