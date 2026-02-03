<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColHrEmpProof extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_emp_proof', function (Blueprint $table) {
            $table->string('doct_type',500)->comment('Document Type of the Proof')->nullable()->after('proof_data');
            $table->bigInteger('id_type')->unsigned()->comment('Type of the Id')->nullable()->after('emp_id');
            $table->foreign('id_type')->references('id')->on('lookups')->onDelete('CASCADE'); 
            $table->date('issue_date')->comment('Date of the issue of Id Proof')->nullable()->after('doct_type');
            $table->date('expiry_date')->comment('Expiry Date of Id Proof')->nullable()->after('issue_date');
            $table->string('description',255)->comment('Description of the Proof')->nullable()->after('expiry_date');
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
