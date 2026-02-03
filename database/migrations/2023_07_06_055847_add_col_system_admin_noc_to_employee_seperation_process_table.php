<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColSystemAdminNocToEmployeeSeperationProcessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            $table->string('enable_noc_by_system_admin')->comment('Enable NOC by System Administrator Yes/No')->nullable()->after('upload_resignation_letter'); 
            $table->integer('submit_system_admin_questions')->after('enable_noc_by_system_admin')->comment('is system admin submit questions')->nullable();
            $table->bigInteger('system_admin_id')->comment('System Administrator ID')->nullable()->after('submit_system_admin_questions'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_seperation_process', function (Blueprint $table) {
            //
        });
    }
}
