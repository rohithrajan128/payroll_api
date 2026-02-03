<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAssetTypeDatatype extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('asset_child_details', function (Blueprint $table) {
            $table->integer('asset_type')->comment('check for assettype')->after('model')->nullable()->change();              

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('asset_child_details', function (Blueprint $table) {
            //
        });
    }
}
