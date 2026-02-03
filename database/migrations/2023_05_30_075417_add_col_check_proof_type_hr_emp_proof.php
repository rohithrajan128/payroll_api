<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColCheckProofTypeHrEmpProof extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_proof', function (Blueprint $table) {
            $table->integer('check_proof_type_id')->after('doct_type')->comment('To check from which section the document is uploaded')->nullable()->default(0);           
            $table->string('check_proof_type',100)->after('check_proof_type_id')->comment('To check from which section the document is uploaded')->nullable()->default('document');           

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
