<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeTodo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('employee_todo', function (Blueprint $table) {
           $table->bigIncrements('id')->comment('unique ID for table');
           $table->integer('favourite')->comment('Favourite')->default(0);
           $table->string('task_name')->comment('Task Name')->nullable();
           $table->integer('assign_to')->comment('Emploee ID who assigned to')->nullable();
           $table->time('remind_me_time')->comment('Remind me time')->nullable();
           $table->date('remind_me_date')->comment('Remind me date')->nullable();
           $table->date('due_date')->comment('Due date')->nullable();
           $table->string('status')->comment('Status')->nullable();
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
        Schema::dropIfExists('employee_todo');
    }
}
