<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAPPROVESTATUSDataType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_leave_approval_matrix', function (Blueprint $table) {
            $table->string('APPROVE_STATUS',25)->comment('Approver status')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ess_leave_approval_matrix', function (Blueprint $table) {
            //
        });
    }
}
