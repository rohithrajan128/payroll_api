<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_documents', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->string('document_name',100)->comment('Document name');
            $table->string('fileurl',200)->comment('File URL for lead documnets');
            $table->unsignedBigInteger('followup_id')->comment('Lead Follow up ID Foreign');
            $table->foreign('followup_id')->references('id')->on('lead_followup')->onDelete('CASCADE');
            $table->integer('status')->default(1)->nullable()->comment('Status of the lead followup');
            $table->string('slug', 255)->comment('Unique slug to edit data')->nullable();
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
        Schema::dropIfExists('lead_documents');
    }
}
