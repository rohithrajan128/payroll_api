<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColomnFileNameAndAddNoteInEmployeeTodo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_todo', function (Blueprint $table) {
            $table->string('add_note',2000)->after('due_date')->comment('Notes for ToDo')->nullable();
            $table->string('file_name')->after('add_note')->comment('File Name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_todo', function (Blueprint $table) {
            //
        });
    }
}
