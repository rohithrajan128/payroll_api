<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_categories', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for asset categories');
            $table->string('short_name')->comment('short name')->nullable();
            $table->integer('asset_type')->comment('Asset Type')->nullable();
            $table->string('asset_tag_id')->comment('Tag ID for asset')->nullable();
            $table->string('asset_tag')->comment('Asset Tag(Y/N)')->nullable();
            $table->integer('serialised_item')->comment('Serialized Item')->nullable();
            $table->integer('parent_id')->comment('parent Id for child table')->nullable()->default(0);
            $table->string('metric')->comment('metric(Y/N')->nullable();
            $table->integer('parent_metric')->comment('parent metric')->nullable();
            $table->integer('child_metric')->comment('child metric')->nullable();
            $table->integer('active')->comment('active')->nullable()->default(1);
            $table->string('alert_value')->comment('Alert Value')->nullable();
            $table->string('slug')->comment('uniquely generated slug')->nullable();
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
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
        Schema::dropIfExists('asset_categories');
    }
}
