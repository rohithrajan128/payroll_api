<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_contacts', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For emp contacts');
            $table->bigInteger('emp_id')->unsigned()->comment('Employee  Id from HR EMPLOYEE')->nullable();
            $table->bigInteger('type_id')->unsigned()->comment('Type Id from emp contacts')->nullable();
            $table->string('contact_id',100)->comment('Contact id for emp contacts')->nullable();
            $table->string('primary',1)->comment('Primary for emp contacts')->nullable();
            $table->integer('status')->comment('status for emp contacts')->nullable();
            $table->string('modifiable',1)->comment('Is this contacts  modifiable?.')->nullable();
            $table->string('deleted',1)->comment('Is this contacts deleted?.')->nullable();
            $table->string('source',100)->comment('Source for emp contacts')->nullable();
            $table->string('attribute1',500)->comment('Attribute1 of the contacts')->nullable();
            $table->string('attribute2',500)->comment('Attribute2 of the contacts')->nullable();
            $table->string('attribute3',500)->comment('Attribute3 of the contacts')->nullable();
            $table->string('attribute4',500)->comment('Attribute4 of the contacts')->nullable();
            $table->string('attribute5',500)->comment('Attribute5 of the contacts')->nullable();
            $table->integer('created_by')->nullable()->comment('Created User');
            $table->integer('updated_by')->nullable()->comment('Updated User');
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
        Schema::dropIfExists('hr_emp_contacts');
    }
}
