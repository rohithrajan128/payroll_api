<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmpSkill extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_emp_skill', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for hr_employee')->nullable();
            $table->string('skill_name', 255)->comment('Name for employee skill')->nullable();
            $table->bigInteger('skill_header_id')->unsigned()->comment('Skill id')->nullable();
            $table->string('short_name', 100)->comment('Short name of employee Skill')->nullable();
            $table->string('description', 255)->comment('Description of employee')->nullable();
            $table->integer('experience')->comment('Expeirence of an employee')->nullable();
            $table->string('rating', 6)->comment('Employee rating such as A,B,C,D etc')->nullable();
            $table->integer('rating_no')->comment('Employee rating number')->nullable();
            $table->string('comments', 255)->comment('Comments for emp education')->nullable();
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
        Schema::dropIfExists('hr_emp_skill');
    }
}
