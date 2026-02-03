<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionSections extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('question_sections', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID sections');
            $table->integer('parent_menu')->comment('In which menu question should display')->nullable();
            $table->string('description',500)->comment('Description')->nullable();
            $table->string('section')->comment('Section order')->nullable();
            $table->string('section_name')->comment('Name of the section')->nullable();
            $table->bigInteger('visible_to')->comment('ID of Who can see the questions')->nullable();
            $table->bigInteger('org_id')->comment('Oraganisation ID')->nullable();
            $table->bigInteger('site_id')->comment('Site ID')->nullable();
            $table->integer('status')->comment('Status of the section')->default(1)->nullable();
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
        Schema::dropIfExists('question_sections');
    }
}
