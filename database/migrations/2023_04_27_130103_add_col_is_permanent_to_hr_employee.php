<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColIsPermanentToHrEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_employee', function (Blueprint $table) {
        $table->dateTime('date_of_confirmation')->after('emp_status')->comment('Date of confirmation for a particular probation to permanent')->nullable();
        $table->integer('is_permanent')->after('date_of_confirmation')->default(0)->nullable()->comment('Status of the record,Permanent or Probation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_employee', function (Blueprint $table) {
            //
        });
    }
}
