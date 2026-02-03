<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkJobHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_job_history', function (Blueprint $table) {
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE'); 
            $table->foreign('type_id')->references('id')->on('lookups')->onDelete('CASCADE');
            $table->foreign('emp_status')->references('id')->on('lookups')->onDelete('CASCADE');
            $table->foreign('job_status')->references('id')->on('lookups')->onDelete('CASCADE');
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
