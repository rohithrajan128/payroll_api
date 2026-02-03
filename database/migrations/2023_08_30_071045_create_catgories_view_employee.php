<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatgoriesViewEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('catgories_view_employee', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID categories view ');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the hr employee')->nullable();
            $table->foreign('emp_id')->references('id')->on('hr_employee')->onDelete('CASCADE');
            $table->bigInteger('categories_id')->unsigned()->comment('Fk for the categories')->nullable();
            $table->foreign('categories_id')->references('id')->on('categories')->onDelete('CASCADE');
            $table->bigInteger('org_id')->unsigned()->comment('Organisation of an employee')->nullable();
            $table->bigInteger('site_id')->unsigned()->comment('Organisation  site of an employee')->nullable();
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('cascade');
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
            $table->integer('is_default_cat_view')->nullable()->default(0)->comment('To show Categories to all employee or particular employee');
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
        Schema::dropIfExists('catgories_view_employee');
    }
}
