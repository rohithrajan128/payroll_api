<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToTimesheet extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            $table->double('compoff_total')->comment('total compoff')->nullable()->after('compoff_type'); 
            $table->double('compoff_credit')->comment('compoff credited')->nullable()->after('compoff_total'); 
            $table->double('compoff_debit')->comment('compoff debited')->nullable()->after('compoff_credit');     
            $table->integer('is_availed')->after('compoff_debit')->default(0)->comment('is compoff availed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ess_emp_timesheet', function (Blueprint $table) {
            //
        });
    }
}
