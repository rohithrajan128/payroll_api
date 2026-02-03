<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFkAssetChildDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       
        Schema::table('asset_child_details', function (Blueprint $table) {
            $table->foreign('asset_details_id')->references('id')->on('asset_header')->onDelete('CASCADE');
            $table->foreign('parent_category')->references('id')->on('asset_categories')->onDelete('CASCADE');
            $table->foreign('child_category')->references('id')->on('asset_categories')->onDelete('CASCADE');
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
