<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrLeaveMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_leave_master', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for leave Table');
            $table->string('leave_name',100)->comment('Leave Name')->nullable();
            $table->string('leave_description',500)->comment('Descriptuon of the leave')->nullable();
            $table->string('applicable_gender',200)->comment('Fk of Lookup table')->nullable();
            $table->bigInteger('applicable_marital_status')->unsigned()->comment('Fk of Lookup table')->nullable();
            $table->integer('min_service_year')->comment('Minimum service year to take Special Leave')->nullable();
            $table->json('emp_type')->comment('Fk of EmployeeNumber table')->nullable();
            $table->json('designation')->comment('Fk of Lookup table')->nullable();
            $table->integer('no_of_leaves_allowed')->comment('Number of leaves allowed')->nullable();
            $table->integer('max_consecutive_days')->comment('Maximum number of consecutive days')->nullable();
            $table->integer('leave_in_advance')->comment('Advance leave')->nullable();
            $table->integer('is_holidays_counted')->comment('Holday Counted')->default(0)->nullable();
            $table->integer('is_special_leave')->comment('Special Leave')->default(0)->nullable();
            $table->integer('is_proof_required')->comment('Proof Required for Leave')->default(0)->nullable();
            $table->integer('is_paid_leave')->comment('Special Leave')->default(1)->nullable();
            $table->bigInteger('auto_detect_excess_leave')->unsigned()->comment('Special Leave')->default(0)->nullable();
            $table->integer('max_accumulation_count')->comment('Max Accumilation Account')->default(0)->nullable();
            $table->integer('is_carry_forward')->comment('Carry forward leave')->nullable();
            $table->integer('is_leave_encash')->comment('Leave Encashable')->default(0)->nullable();
            $table->integer('min_leave_required_encash')->comment('Min ;leave is required to encash leave')->nullable();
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
        Schema::dropIfExists('hr_leave_master');
    }
}
