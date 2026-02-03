<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColCandidateFileUploadToCandidateDocs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate_docs', function (Blueprint $table) {
            $table->Integer('is_creation_upload')->comment('Documet upload from candidate creation')->nullable()->default(0)->after('mimetype');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('candidate_docs', function (Blueprint $table) {
            //
        });
    }
}
