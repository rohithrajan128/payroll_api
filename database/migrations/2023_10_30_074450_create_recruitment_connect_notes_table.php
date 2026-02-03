<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentConnectNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitment_connect_notes', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->string('comment',2000)->comment('comment');
            $table->unsignedBigInteger('connect_id')->comment('foreign key for recruitment connect table');
            $table->foreign('connect_id')->references('id')->on('recruitment_connect')->onDelete('CASCADE');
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
        Schema::dropIfExists('recruitment_connect_notes');
    }
}
