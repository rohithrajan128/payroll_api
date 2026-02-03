<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkEssLeaveTransaction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_leave_transaction', function (Blueprint $table) {
        $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
        $table->foreign('leave_application_id')->references('id')->on('apply_leave')->onDelete('CASCADE');
        $table->foreign('reduction_leave_type_id')->references('id')->on('hr_leave_master')->onDelete('CASCADE');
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
