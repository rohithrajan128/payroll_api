<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePmoProjectAllocationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pmo_project_allocation', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique ids forproject allocation');
            $table->bigInteger('emp_id')->unsigned()->comment('Emp id for project allocation')->nullable();
            $table->bigInteger('project_id')->unsigned()->comment('Project id for project allocation')->nullable();
            $table->date('start_date')->comment('Allocation start date for project allocation')->nullable();
            $table->date('end_date')->comment('Allocation end date for project allocation')->nullable();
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
        Schema::dropIfExists('pmo_project_allocation');
    }
}
