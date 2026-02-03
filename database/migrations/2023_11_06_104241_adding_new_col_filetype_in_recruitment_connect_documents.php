<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddingNewColFiletypeInRecruitmentConnectDocuments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recruitment_connect_documents', function (Blueprint $table) {
            $table->string('filetype')->after('document_name')->comment('Type of uploaded file')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recruitment_connect_documents', function (Blueprint $table) {
            //
        });
    }
}
