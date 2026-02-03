<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColHrEmpJobProjects extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_job_projects', function (Blueprint $table) {
            $table->string('slug', 1000)->after('technologies')->comment('Uniquely generated slug projects');
            $table->integer('status')->after('slug')->default(1)->comment('Status if the record is active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
