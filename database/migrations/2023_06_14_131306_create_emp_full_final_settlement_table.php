<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpFullFinalSettlementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emp_full_final_settlement', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('emp_id')->unsigned()->comment('Employee ID')->nullable();
            $table->date('date_of_full_and_final_settlement')->comment('Date of Full and Final Settlement')->nullable(); 
            $table->string('amount_transferred', 255)->comment('Amount Transferred')->nullable();
            $table->string('mode_of_transfer', 255)->comment('Mode of transfer')->nullable();
            $table->string('transfer_reference', 255)->comment('Transfer Reference')->nullable();          
            $table->string('slug', 1000)->comment('Uniquely generated slug for Employee full')->nullable();
            $table->string('releaving_documents_url', 255)->comment('Releaving Document URL')->nullable();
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
        Schema::dropIfExists('emp_full_final_settlement');
    }
}
