<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColomnRemainingFndOrg extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fnd_org', function (Blueprint $table) {
            $table->date('established_date')->comment('Date of Establish')->after('working_days')->nullable(); 
            $table->string('tan_no')->comment('TAN Number')->after('established_date')->nullable(); 
            $table->string('pan_no')->comment('PAN Number')->after('tan_no')->nullable(); 
            $table->string('pt_reg_no')->comment('PT Reg Number')->after('pan_no')->nullable(); 
            $table->string('epfo_reg_no')->comment('EPFO Reg Number')->after('pt_reg_no')->nullable();  
            $table->string('esic_reg_no')->comment('ESIC Reg Number')->after('epfo_reg_no')->nullable(); 
            $table->string('cov_under_graduity',10)->comment('Covered Under Graduity Act 1972')->after('esic_reg_no')->nullable(); 
            $table->string('establishment_type')->comment('Establiment Type')->after('cov_under_graduity')->nullable(); 
            $table->string('website')->comment('Website')->after('establishment_type')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       
    }
}
