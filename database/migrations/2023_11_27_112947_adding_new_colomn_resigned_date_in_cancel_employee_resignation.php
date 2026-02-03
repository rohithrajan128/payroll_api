<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColomnResignedDateInCancelEmployeeResignation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cancel_employee_resignation', function (Blueprint $table) {
            $table->string('resigned_date')->after('remark')->comment('Last Resigned date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cancel_employee_resignation', function (Blueprint $table) {
            //
        });
    }
}
