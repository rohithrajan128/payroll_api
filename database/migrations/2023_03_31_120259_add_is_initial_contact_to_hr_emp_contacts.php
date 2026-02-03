<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsInitialContactToHrEmpContacts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_contacts', function (Blueprint $table) {
            $table->Integer('is_initial_contact')->after('status')->default(0)->comment('Is a initial contact or not stored during creation and updation of user personal details')->nullable();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_emp_contacts', function (Blueprint $table) {
            //
        });
    }
}
