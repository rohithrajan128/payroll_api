<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePmoProjectyActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pmo_projecty_activities', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique ids for project');
            $table->bigInteger('activity_id')->unsigned()->comment('Activity id for project activity')->nullable();
            $table->bigInteger('project_id')->unsigned()->comment('Project id for project activity')->nullable();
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
        Schema::dropIfExists('pmo_projecty_activities');
    }
}
