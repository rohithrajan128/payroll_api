<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColLeaveApprovalStatusToEssLeaveApprovalMatrix extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('apply_leave', function (Blueprint $table) {
            $table->integer('hr_comments_leave_approval')->default(0)->comment('To show comments to hr After rejection of leave in same day')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ess_leave_approval_matrix', function (Blueprint $table) {
            //
        });
    }
}
