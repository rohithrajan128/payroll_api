<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrLeaveCalcSetup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_leave_calc_setup', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for leave Table');
            $table->bigInteger('org_id')->unsigned()->comment('Fk of the orgnisation')->nullable();
            $table->bigInteger('leave_id')->unsigned()->comment('Fk of the LeaveMaster')->nullable();
            $table->bigInteger('current_calculation_type_id')->unsigned()->comment('Fk of the lookups')->nullable();
            $table->bigInteger('next_calculation_type_id')->unsigned()->comment('Fk of the lookups')->nullable();
            $table->date('effective_date')->comment('On which date Caluculation should start')->nullable();
            $table->date('updation_date')->comment('updation on date calculation')->nullable();
            $table->string('slug',1000)->comment('uniquely generated slug')->nullable();
            $table->integer('status')->comment('Status for Leave Rules')->default(1)->nullable();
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
        Schema::dropIfExists('hr_leave_calc_setup');
    }
}
