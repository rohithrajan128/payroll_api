<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('salutation');
            $table->dropColumn('name');
            $table->dropColumn('lastname');
            $table->dropColumn('gender');
            $table->dropColumn('dob');
            $table->dropColumn('address');
            $table->dropColumn('country');
            $table->dropColumn('state');
            $table->dropColumn('city');
            $table->dropColumn('postcode');
            $table->dropColumn('description');
            $table->dropColumn('image_url');
            $table->dropColumn('last_login');
            $table->dropColumn('role_id');
            $table->dropColumn('mobile');
            $table->dropColumn('phone');
           // $table->dropForeign('users_org_id_foreign');
            // $table->dropColumn('org_id');
            $table->dropColumn('slug');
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
