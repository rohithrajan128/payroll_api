<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadFollowupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_followup', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for the table');
            $table->unsignedBigInteger('contact_id')->comment('Lead Contact ID foreign');
            $table->foreign('contact_id')->references('id')->on('lead_contacts')->onDelete('CASCADE');
            $table->date('followup_date')->comment('Follow up Date')->nullable();
            $table->longText('comments')->comment('Commnets for lead follow up')->nullable();
            $table->string('followup_type',50)->comment('Type of follow up phone,direct,email etc');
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
        Schema::dropIfExists('lead_followup');
    }
}
