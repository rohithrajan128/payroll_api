<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentConnectDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitment_connect_documents', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->string('document_name', 100)->comment('Document name');
            $table->string('fileurl', 200)->comment('File URL for connect documnets');
            $table->unsignedBigInteger('connect_id')->comment('Foreign key for recruitment connect table');
            $table->foreign('connect_id')->references('id')->on('recruitment_connect')->onDelete('CASCADE');
            $table->integer('status')->default(1)->nullable()->comment('Status of document');
            $table->string('slug', 255)->comment('Unique slug')->nullable();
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
        Schema::dropIfExists('recruitment_connect_documents');
    }
}
