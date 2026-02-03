<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTimelineTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads_timeline', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->unsignedBigInteger('lead_id')->comment('foreign key for leads table');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('CASCADE');
            $table->string('description', 5000)->comment('description');
            $table->string('type', 100)->comment('Timeline type');
            $table->integer('status')->default(1)->nullable()->comment('Status');
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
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
        Schema::dropIfExists('leads_timelines');
    }
}
