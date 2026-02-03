<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColSkillToHrEmpSkill extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_skill', function (Blueprint $table) {
            // $table->string('proficiency')->comment('proficiency')->after('skill_name')->nullable();
            // $table->string('last_worked_on')->comment('last_used')->after('proficiency')->nullable();
            // $table->dropForeign('hr_emp_skill_emp_id_foreign');
            // $table->dropColumn('skill_header_id');
            // $table->dropColumn('short_name');
            // $table->dropColumn('comments');
            // $table->dropColumn('postcode');


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_emp_skill', function (Blueprint $table) {
            //
        });
    }
}
