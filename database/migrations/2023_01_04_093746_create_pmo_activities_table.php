<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePmoActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pmo_activities', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique ids foractivites');
            $table->string('activity_name', 100)->comment('Leave activite name')->nullable();
            $table->bigInteger('category_id')->unsigned()->comment('Category id for leave')->nullable();
            $table->string('description', 250)->comment('Description for activities')->nullable();
            $table->integer('created_by')->nullable()->comment('Created User Data');
            $table->integer('updated_by')->nullable()->comment('Updated User Data');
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
        Schema::dropIfExists('pmo_activities');
    }
}
