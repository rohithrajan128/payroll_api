<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_contacts', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->string('contact_name', 255)->comment('Name of the contact')->nullable();
            $table->string('phone_code', 5)->nullable()->comment('Phone code');
            $table->bigInteger('contact_phone')->nullable()->comment('Contact phone number');
            $table->string('contact_email', 100)->nullable()->comment('Contact email address');
            $table->string('is_primary', 10)->default('Y')->nullable()->comment('Is this the primary contact?');
            $table->integer('status')->default(1)->nullable()->comment('Status of the lead contact');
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
        Schema::dropIfExists('contacts');
    }
}
