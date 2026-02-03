<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnUniqueTimelineIdEssLeaveApprovalMatrix extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_leave_approval_matrix', function (Blueprint $table) {
            $table->string('UNIQUE_TIMELINE_ID' , 100)->after('APPROVER_COMMENTS')->comment('Unique Id to store leave application timeline')->nullable();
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
