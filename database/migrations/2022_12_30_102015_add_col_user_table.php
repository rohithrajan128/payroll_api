<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->after('id')->nullable();
            $table->string('auto_gen_emp_id', 100)->comment('Auto generated employee id')->after('emp_id')->nullable();
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE'); 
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
