<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePmoProjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pmo_project', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For projects');
            $table->string('project_name', 100)->comment('List name for the projects.')->nullable();
            $table->date('start_date')->comment('Start date for project')->nullable();
            $table->date('end_date')->comment('End date for project')->nullable();
            $table->longText('description')->comment('Description for project')->nullable();
            $table->bigInteger('project_manager_id')->unsigned()->comment('Project manager id for project')->nullable();
            $table->string('active_flag', 1)->comment('Active flag for project')->nullable();
            $table->integer('created_by')->nullable()->comment('Created User Data');
            $table->integer('updated_by')->nullable()->comment('Updated User Data');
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
        Schema::dropIfExists('pmo_project');
    }
}
