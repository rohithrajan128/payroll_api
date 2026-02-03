<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColIsFileUploadToHrLeaveMaster extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_leave_master', function (Blueprint $table) {
            $table->integer('is_file_upload')->after('is_paid_leave')->default(0)->comment('Is file upload required')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_leave_master', function (Blueprint $table) {
            //
        });
    }
}
