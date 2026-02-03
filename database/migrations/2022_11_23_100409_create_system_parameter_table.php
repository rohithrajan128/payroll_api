<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemParameterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_parameter', function (Blueprint $table) {
            $table->bigInteger('id', true)->unsigned()->comment('Primary Key Column');
            $table->string('parameter_name', 50)->unique()->comment('Unique name of the parameter')->nullable();
            $table->string('parameter_value', 1000)->comment('Value of the parameter')->nullable();
            $table->string('description', 4000)->comment('Description of the parameter')->nullable();
            $table->string('modifiable', 1)->comment('Is the parameter modifiable by the end user?')->nullable();
            $table->string('data_type', 20)->comment('Teh data type of the the parameter e.g. Text, YN, Numeric')->nullable();
            $table->string('mandatory', 1)->comment('Is this parameter mandatory?')->nullable();
            $table->bigInteger('is_file_upload')->comment('URL of the attachment')->default(0)->nullable();
            $table->string('status', 1)->default(1)->comment('Is the record active');
            $table->string('slug', 1000)->comment('Uniquely generated slug for system parameter');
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
        Schema::dropIfExists('system_parameter');
    }
}
