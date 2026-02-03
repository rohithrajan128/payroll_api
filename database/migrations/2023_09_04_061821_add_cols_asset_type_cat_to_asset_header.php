<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsAssetTypeCatToAssetHeader extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('asset_header', function (Blueprint $table) {
            $table->string('assettype', 500)->comment('Asset Type')->nullable()->after('department');
            $table->string('asset_categorytype', 255)->comment('Asset category')->nullable()->after('assettype');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('asset_header', function (Blueprint $table) {
            //
        });
    }
}
