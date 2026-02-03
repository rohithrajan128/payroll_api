<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEssLeaveApprovalMatrix extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ess_leave_approval_matrix', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for ess leave approval matrix');
            $table->bigInteger('LEAVE_ID')->unsigned()->comment('Foriegn key of leave id')->nullable();
            $table->integer('APPROVE_ID')->comment('Foriegn key of project manager id')->nullable();
            $table->foreign('LEAVE_ID')->references('id')->on('apply_leave');
            $table->integer('APPROVE_STATUS')->comment('Approver status')->nullable();
            $table->string('APPROVE_TYPE')->comment('Approver type')->nullable();
            $table->string('APPROVER_COMMENTS' , 500)->comment('Approver comments')->nullable();
            $table->integer('CREATED_BY')->comment('Person who created')->nullable();
            $table->integer('UPDATED_BY')->comment('person who updated')->nullable();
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
        Schema::dropIfExists('ess_leave_approval_matrix');
    }
}
