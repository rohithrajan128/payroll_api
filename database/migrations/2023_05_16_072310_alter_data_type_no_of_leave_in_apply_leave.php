<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterDataTypeNoOfLeaveInApplyLeave extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('apply_leave', function (Blueprint $table) {
            $table->decimal('no_of_leaves',8,1)->after('leave_type')->default(0)->comment('No of leaves taken')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('apply_leave', function (Blueprint $table) {
            //
        });
    }
}
