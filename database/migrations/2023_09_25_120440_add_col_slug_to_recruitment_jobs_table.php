<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColSlugToRecruitmentJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            $table->string('slug', 1000)->after('status')->comment('Uniquely generated slug');
            $table->renameColumn('descriprion', 'description');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_jobs', function (Blueprint $table) {
            //
        });
    }
}
