<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColPhoneHrEmpRelationshipTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_relationship_types', function (Blueprint $table) {
            $table->string('phone', 15)->comment('Emergency Phone number')->nullable()->after('dob');
            $table->integer('is_emergency')->default(0)->comment('Emergency contact is required field or not')->nullable()->after('phone');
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
