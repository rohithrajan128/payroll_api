<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetChildDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_child_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for asset entire details');
            $table->bigInteger('asset_details_id')->unsigned()->comment('id of asset header')->nullable();
            $table->bigInteger('parent_category')->unsigned()->comment('parent category for child table')->nullable()->default(0);
            $table->bigInteger('child_category')->unsigned()->comment('child category for the table')->nullable();
            $table->string('asset_tag_id')->comment('Tag ID for asset')->nullable();
            $table->string('metric')->comment('metric')->nullable();
            $table->string('metric_value')->comment('Metric value')->nullable();
            $table->integer('quantity')->comment('number of assets')->nullable();
            $table->bigInteger('unit_cost')->unsigned()->comment('cost per unit')->nullable();
            $table->integer('tax_rate')->comment('tax on assets')->nullable();
            $table->bigInteger('total_cost')->unsigned()->comment('Total cost per unit')->nullable();
            $table->string('location')->comment('location')->nullable();
            $table->string('brand')->comment('brand')->nullable();
            $table->string('model')->comment('model')->nullable();           
            $table->string('asset_type')->comment('check for assettype')->nullable();              
            $table->string('asset_categorytype')->comment('check for assettypecategory')->nullable();              
            $table->string('serial_no')->comment('manufacturer serial number')->nullable();              
            $table->integer('status')->default(1)->comment('status of asset')->nullable();
            $table->string('slug')->comment('uniquely generated slug')->nullable();
            $table->string('depreciation')->comment('depreciation')->nullable();
            $table->string('contracts')->comment('contracts')->nullable();
            $table->string('Insurance')->comment('Insurance')->nullable();
            $table->string('maintenance')->comment('maintenance')->nullable();
            $table->string('warranties')->comment('warranties')->nullable();
            $table->string('documents')->comment('documents')->nullable();
            $table->string('photos_asset')->comment('multiple photos of asset')->nullable();

           $table->integer('created_by')->nullable()->comment('Created User Data');
            $table->integer('updated_by')->nullable()->comment('Updated User Data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('asset_child_details');
    }
}
