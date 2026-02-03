<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColApproveCommentsRejectLeaveToEssLeaveApprovalMatrix extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ess_leave_approval_matrix', function (Blueprint $table) {
            $table->string('approve_comments_reject_leave',500)->comment('Reject or Approve Comments when hr cancelled or approve leave for same date')->nullable()->after('UNIQUE_TIMELINE_ID');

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
