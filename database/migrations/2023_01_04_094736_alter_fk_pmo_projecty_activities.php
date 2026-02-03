<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFkPmoProjectyActivities extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pmo_projecty_activities', function (Blueprint $table) {
            $table->foreign('activity_id')->references('id')->on('pmo_activities')->onDelete('CASCADE');   
            $table->foreign('project_id')->references('id')->on('pmo_project')->onDelete('CASCADE');   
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
