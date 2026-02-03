<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_comments', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for Lead Comments');
            $table->string('title',500)->comment('Comment title');
            $table->string('comment',2000)->comment('Lead comment');
            $table->unsignedBigInteger('lead_id')->comment('foreign key for leads table');
            $table->string('status')->comment('Status for the comment')->default(1)->nullable();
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
        Schema::dropIfExists('lead_comments');
    }
}
