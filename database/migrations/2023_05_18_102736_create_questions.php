<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID questions');
            $table->integer('org_id')->comment('Organisation Id')->nullable();
            $table->integer('site_id')->comment('Site Id')->nullable();
            $table->string('questions',1000)->comment('Questions')->nullable();
            $table->integer('role_type_id')->comment('who can see the questions')->nullable();
            $table->string('lookup_parent_name')->comment('Parent shortname of lookups')->nullable();
            $table->string('field_type')->comment('field_type')->nullable();
            $table->bigInteger('sequence')->comment('Sequence')->nullable();
            $table->string('is_field_required')->comment('Field is required or not ?')->nullable();
            $table->integer('status')->comment('Status of the question')->nullable();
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
        Schema::dropIfExists('questions');
    }
}
