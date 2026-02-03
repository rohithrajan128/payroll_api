<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DroppingUnwantedColomnsFromContactConnects extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_contacts', function (Blueprint $table) {
            $table->dropColumn('company_name');
            $table->dropColumn('service_provide');
            $table->dropColumn('mobile_no');
            $table->dropColumn('address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_contacts', function (Blueprint $table) {
            //
        });
    }
}
