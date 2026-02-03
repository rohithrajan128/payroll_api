<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEssLeaveTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ess_leave_transaction', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for assign maneger table');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the hr employee')->nullable();
            $table->bigInteger('leave_application_id')->unsigned()->comment('Fk for the Leave Master')->nullable();
            $table->date('leave_deduction_date')->comment('Leave Deduction Date ')->nullable();
            $table->double('no_of_leaves',11,10)->comment('Number of  leaves')->nullable();
            $table->bigInteger('reduction_leave_type_id')->unsigned()->comment('Fk of the leave application')->nullable();
            $table->string('updated_flag')->default('Y')->comment('updation flag')->nullable();
            $table->string('financial_year')->comment('finacncial flag')->nullable();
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
        Schema::dropIfExists('ess_leave_transaction');
    }
}
