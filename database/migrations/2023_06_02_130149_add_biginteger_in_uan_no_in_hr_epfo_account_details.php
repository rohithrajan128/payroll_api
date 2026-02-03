<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBigintegerInUanNoInHrEpfoAccountDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_epfo_account_details', function (Blueprint $table) {
            $table->bigInteger('uan')->comment('UAN Number of an Employee')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_epfo_account_details', function (Blueprint $table) {
            //
        });
    }
}
