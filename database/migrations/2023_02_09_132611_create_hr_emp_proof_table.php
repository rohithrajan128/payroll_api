<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpProofTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_proof', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key Field');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->string('proof_id',255)->comment('Proof name')->nullable();
            $table->string('proof_data', 250)->comment('Proof details')->nullable();
            $table->integer('status')->default(1)->comment('Status of an employee')->nullable();
            $table->string('slug', 1000)->comment('Uniquely generated slug')->nullable();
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
        Schema::dropIfExists('hr_emp_proof');
    }
}
