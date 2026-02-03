<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgeOccupationQualifiactionLangKnownInHrEmpRelationshipTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_relationship_types', function (Blueprint $table) {
            $table->integer('age')->comment('Age')->nullable()->after('is_emergency'); 
            $table->json('lang_known')->comment('Language Known')->nullable()->after('age'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_emp_relationship_types', function (Blueprint $table) {
            //
        });
    }
}
