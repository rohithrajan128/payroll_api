<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExitInterviewProcessHr extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exit_interview_process_hr', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for exit inteerview process table');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the hr employee')->nullable();
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');    
            $table->integer('question_id')->comment('Question Id')->nullable();
            $table->string('question_ans',1000)->comment('question Answer')->nullable();
            $table->string('status')->comment('status of the action')->nullable();
            $table->date('creation_date')->comment('Date of creation')->nullable();
            $table->date('updation_date')->comment('date of Updation')->nullable();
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
        Schema::dropIfExists('exit_interview_process_hr');
    }
}
