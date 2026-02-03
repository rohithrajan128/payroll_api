<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColLeaveMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_leave_master', function (Blueprint $table) {
            $table->string('effective_year')->comment('Effective year of the leave ')->nullable()->after('designation'); 
            $table->string('effective_end_date')->comment('End Date of the leave ')->nullable()->after('effective_year'); 
            $table->string('leave_calculation_year')->comment('Leave Calculation Year Finacial year or Calnder ')->nullable()->after('effective_end_date'); 
            $table->string('date_confirmation')->comment('Date of confirmation of an employee')->nullable()->after('leave_calculation_year'); 
            $table->json('emp_id')->comment('Id of the employee')->nullable()->after('leave_calculation_year')->after('date_confirmation'); 
            $table->json('department')->comment('Save all the Department')->after('designation')->nullable()->after('emp_id'); 
            $table->json('exception_site_id')->comment('All the Exception rules site id ')->after('department')->nullable(); 
            $table->json('exception_emp_type')->comment('All the Exception rules for exception employee type ')->after('exception_site_id')->nullable(); 
            $table->json('exception_designation')->comment('All the Exception rules for exception designation')->after('exception_emp_type')->nullable(); 
            $table->json('site_id')->comment('Save all the organisation Site details')->after('exception_designation')->nullable(); 
            $table->json('exception_role')->comment('All the Exception rules for exception roles')->after('site_id')->nullable(); 
            $table->json('role')->comment('All the rules for  roles')->after('exception_role')->nullable(); 
            $table->json('exception_department')->comment('All the exception rules for  department')->after('role')->nullable(); 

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
