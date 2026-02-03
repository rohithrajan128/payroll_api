<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpBankDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_bank_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key Field');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->bigInteger('account_type_id')->unsigned()->comment('Fk for Lookups')->nullable();
            $table->string('bank_name',100)->comment('Name of the Bank')->nullable();
            $table->string('ifsc_code',100)->comment('Ifsc Code of the Bank')->nullable();
            $table->string('branch_name',100)->comment('Branch name of the bank')->nullable();
            $table->string('account_no',100)->comment('Account Number')->nullable();
            $table->string('name_as_per_bank_records',100)->comment('Name as per Bank Records')->nullable();
            $table->string('bank_address',100)->comment('Address of the Bank')->nullable();
            $table->integer('primary')->comment('Is this primary Bank account number for the Employee?')->nullable();
            $table->integer('modifiable')->comment('Is this emp bank details  modifiable?.')->nullable();
            $table->integer('deleted')->comment('Is this Bank Details can be Deleted?')->nullable();
            $table->string('source', 100)->comment('Source of Bank Details')->nullable();
            $table->string('attribute1')->comment('Attribute1  of Bank Details')->nullable();
            $table->string('attribute2')->comment('Attribute2  of Bank Details')->nullable();
            $table->string('attribute3')->comment('Attribute3  of Bank Details')->nullable();
            $table->string('attribute4')->comment('Attribute4  of Bank Details')->nullable();
            $table->string('attribute5')->comment('Attribute5  of Bank Details')->nullable();
            $table->integer('ctc')->comment('CTC')->nullable();
            $table->date('next_review_date')->comment('Review Date')->nullable();
            $table->string('payment_metod',12)->comment('Payment Methods')->nullable();
            $table->integer('salary_config_id')->comment('Salary Config Id')->nullable();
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
        Schema::dropIfExists('hr_emp_bank_details');
    }
}
