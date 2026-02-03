<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpRelationshipTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_relationship_types', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id for emp relationship types');
            $table->bigInteger('emp_id')->unsigned()->comment('Employee Id for reference')->nullable();
            $table->bigInteger('type_id')->unsigned()->nullable()->comment('Typeid for emp relationship types')->nullable();
            $table->string('first_name', 100)->nullable()->comment('Firstname for emp relationship types');
            $table->string('last_name', 100)->nullable()->comment('Last name for emp relationship types');
            $table->date('dob')->nullable()->comment('Dob for emp relationship types');
            $table->string('place_of_birth', 100)->nullable()->comment('Place of birth for emp relationship types');
            $table->string('primary', 1)->nullable()->comment('Primary for emp relationship types');
            $table->string('nominee', 1)->nullable()->comment('Nominee for emp relationship types');
            $table->integer('status')->nullable()->comment('Status for emp relationship types');
            $table->string('modifiable', 1)->nullable()->comment('Is this for emp relationship types modifiable?.');
            $table->string('deleted', 1)->nullable()->comment('Is this for emp relationship types deleted?.');
            $table->string('source', 100)->nullable()->comment('Source for the emp relationship types');
            $table->string('attribute1', 500)->nullable()->comment('Attribute1 of the emp relationship types');
            $table->string('attribute2', 500)->nullable()->comment('Attribute2 of the emp relationship types');
            $table->string('attribute3', 500)->nullable()->comment('Attribute3 of the emp relationship types');
            $table->string('attribute4', 500)->nullable()->comment('Attribute4 of the emp relationship types');
            $table->string('attribute5', 500)->nullable()->comment('Attribute5 of the emp relationship types');
            $table->integer('nomination_percentage')->nullable()->comment('Nomination percentage for the emp relationship types');
            $table->string('occupation', 100)->nullable()->comment('occupation of the emp relationship types');
            $table->string('qualification', 100)->nullable()->comment('qualification of the emp relationship types');
            $table->integer('contactnumber')->nullable()->comment('contactnumber of the emp relationship types');
            $table->string('passport_number', 50)->nullable()->comment('passport_number of the emp relationship types');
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
        Schema::dropIfExists('hr_emp_relationship_types');
    }
}
