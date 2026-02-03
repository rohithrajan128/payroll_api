<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnDoctTypeToHrEmployeeEduDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_employee_edu_details', function (Blueprint $table) {
            $table->string('doct_type')->comment('documnet type')->nullable()->after('enrolment_no'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_employee_edu_details', function (Blueprint $table) {
            //
        });
    }
}
