<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpAddressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_address', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For emp address');
            $table->bigInteger('emp_id')->unsigned()->comment('Employee  Id from HR EMPLOYEE')->nullable();
            $table->string('address_type',20)->comment('Address Type field')->nullable();
            $table->string('address_line1',255)->comment('Address Line1 field')->nullable();
            $table->string('address_line2',255)->comment('Address Line2 field')->nullable();
            $table->string('address_line3',255)->comment('Address Line3 field')->nullable();
            $table->integer('county')->nullable()->comment('City');
            $table->integer('state')->nullable()->comment('State');
            $table->integer('country')->nullable()->comment('Country');
            $table->string('postcode',100)->comment('Postal Code')->nullable();
            $table->integer('status')->comment('Active or Not')->nullable();
            $table->string('modifiable',1)->comment('Row can be modified or Not')->nullable();
            $table->string('deleted',1)->comment('Deleted or not')->nullable();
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
        Schema::dropIfExists('hr_emp_address');
    }
}
