<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsToLeads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('linkedin',255)->after('deal_size')->nullable()->comment('Lead linkedin');
            $table->string('skype',255)->after('linkedin')->nullable()->comment('Lead linkedin');
            $table->string('facebook',255)->after('skype')->nullable()->comment('Lead twitter');
            $table->string('twitter',255)->after('facebook')->nullable()->comment('Lead youtube');
            $table->string('lead_source',100)->after('twitter')->nullable()->comment('Lead source');
     
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            //
        });
    }
}
