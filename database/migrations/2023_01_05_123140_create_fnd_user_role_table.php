<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFndUserRoleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fnd_user_role', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('The unique id of the record');
            $table->bigInteger('user_id')->unsigned()->comment('Fk for the Employee')->nullable();
            $table->bigInteger('role_id')->unsigned()->comment('Fk for the Role')->nullable();
            $table->integer('status')->comment('Status for user role')->nullable();
            $table->integer('modifiable')->comment('It indicates Modifiable')->nullable();
            $table->integer('deleted')->comment('Is this for role deleted?.')->nullable();
            $table->string('attribute1')->comment('Attribute1 for user role')->nullable();
            $table->string('attribute2')->comment('Attribute2 for user role')->nullable();
            $table->string('attribute3')->comment('Attribute3 for user role')->nullable();
            $table->string('attribute4')->comment('Attribute4 for user role')->nullable();
            $table->string('attribute5')->comment('Attribute5 for user role')->nullable();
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
        Schema::dropIfExists('fnd_user_role');
    }
}
