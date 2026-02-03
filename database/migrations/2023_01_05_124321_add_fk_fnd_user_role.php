<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkFndUserRole extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fnd_user_role', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('hr_employee')->onDelete('CASCADE');   
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('CASCADE');   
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
