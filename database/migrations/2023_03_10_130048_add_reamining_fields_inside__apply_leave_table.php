<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReaminingFieldsInsideApplyLeaveTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('apply_leave', function (Blueprint $table) {
            $table->string('HR_LOP_REASON',500)->comment('loss of pay reason by HR')->nullable()->after('relation_type');
            $table->string('LOP_STATUS')->comment('loss of pay status')->nullable()->after('HR_LOP_REASON');
            $table->integer('APPLY_FOR_CANCEL')->comment('status of aplly for cancel')->nullable()->after('LOP_STATUS');
            $table->string('APPROVAL_LEVEL')->comment('Approval level')->nullable()->after('APPLY_FOR_CANCEL');
            $table->string('FILENAME')->comment('File name')->nullable()->after('APPROVAL_LEVEL');
            $table->string('MIMETYPE')->comment('Mime Type')->nullable()->after('FILENAME');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('apply_leave', function (Blueprint $table) {
            //
        });
    }
}
