<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEssEmpTaskDetailsLineTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ess_emp_task_details_line', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('The unique id of the record');
            $table->bigInteger('header_id')->unsigned()->comment('Unique header id for ess emp task details line')->nullable();
            $table->bigInteger('activity_id')->unsigned()->comment('Unique activity id for ess emp task details line')->nullable();
            $table->string('task_detail',2000)->comment('Task detail for ess emp task details line')->nullable();
            $table->integer('effort')->nullable()->comment('Effort for ess emp task details line');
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
        Schema::dropIfExists('ess_emp_task_details_line');
    }
}
