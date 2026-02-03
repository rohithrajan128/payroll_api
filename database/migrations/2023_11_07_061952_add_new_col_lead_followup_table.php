<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColLeadFollowupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lead_followup', function (Blueprint $table) {
            $table->unsignedBigInteger('lead_id')->after('id')->comment('foreign key for leads table');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('CASCADE');

            $table->time('followup_time')->after('followup_date')->comment('Followup time')->nullable();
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
