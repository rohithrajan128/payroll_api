<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notification', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('org_id')->unsigned()->comment('Organisation of an employee')->nullable();
            $table->bigInteger('site_id')->unsigned()->comment('Organisation  site of an employee')->nullable();
            $table->bigInteger('manager_id')->unsigned()->comment('Manager ID')->nullable();
            $table->bigInteger('emp_id')->unsigned()->comment('Employee ID')->nullable();
            $table->string('title')->comment('Notification Title')->nullable();
            $table->string('body',500)->comment('Notification Body')->nullable();
            $table->integer('is_new')->default(0)->comment('It is a new notification')->nullable();
            $table->string('slug')->comment('Status of notification')->nullable();
            $table->integer('status')->default(1)->comment('Status of notification')->nullable();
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
        Schema::dropIfExists('notification');
    }
}
