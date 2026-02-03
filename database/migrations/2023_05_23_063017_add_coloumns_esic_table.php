<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColoumnsEsicTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('emp_esic_details', function (Blueprint $table) {
            $table->bigInteger('org_id')->unsigned()->comment('Organisation Id')->nullable()->after('emp_id');
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('CASCADE');
            $table->bigInteger('site_id')->unsigned()->comment('Site Id')->nullable()->after('org_id');
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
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
