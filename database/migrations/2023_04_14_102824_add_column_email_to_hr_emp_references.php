<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnEmailToHrEmpReferences extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_references', function (Blueprint $table) {
            $table->string('email', 100)->after('contact_no')->nullable()->comment('Email of the reference contact');
            $table->bigInteger('job_history_id')->after('name')->unsigned()->comment('Id of hr_emp_job_history')->nullable();  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      
    }
}
