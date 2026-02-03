<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnouncementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('announcement', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID announcements');
            $table->bigInteger('org_id')->unsigned()->comment('Organisation Id')->nullable();
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
            $table->bigInteger('site_id')->unsigned()->comment('Site Id')->nullable();
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
            $table->string('title',1000)->comment('Announcements Title')->nullable();
            $table->longText('content')->comment('Announcements Content')->nullable();
            $table->string('document_upload',500)->comment('Document path')->nullable();
            $table->integer('status')->default(1)->comment('Status of the question')->nullable();
            $table->string('slug',1000)->comment('uniquely generated slug for asset');
            $table->integer('created_by')->comment('who created the data')->nullable(); 
            $table->integer('updated_by')->comment('who updated the data')->nullable(); 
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
        Schema::dropIfExists('announcement');
    }
}
