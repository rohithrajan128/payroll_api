<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddressToHrEmpAddress extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_address', function (Blueprint $table) {
            $table->dropColumn('address_line1');
            $table->dropColumn('address_line2');
            $table->dropColumn('address_line3');
            $table->string('address',500)->after('address_type')->nullable()->comment('Address field');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_emp_address', function (Blueprint $table) {
            //
        });
    }
}
