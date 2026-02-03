<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveApprovalTimelineTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_approval_timeline', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for ess leave approval matrix');
            $table->bigInteger('leave_id')->unsigned()->comment('Foriegn key of leave id')->nullable();
            $table->integer('approve_id')->comment('Foriegn key of project manager id')->nullable();
            $table->foreign('leave_id')->references('id')->on('apply_leave');
            $table->string('approve_status',25)->comment('Approver status')->nullable();
            $table->string('approve_type')->comment('Approver type')->nullable();
            $table->string('approver_comments' , 500)->comment('Approver comments')->nullable();
            $table->integer('created_by')->comment('Person who created')->nullable();
            $table->integer('updated_by')->comment('person who updated')->nullable();
            $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_approval_timeline');
    }
}
