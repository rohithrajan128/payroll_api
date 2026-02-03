<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetMaintenanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_maintenance', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for asset details');

            $table->string('maintenance_type')->comment('Type of maintenance')->nullable;
            $table->date('start_date')->comment('maintenance start date')->nullable();
            $table->date('end_date')->comment('maintenance end date')->nullable();
            $table->string('vendor')->comment('vendor name')->nullable;
            $table->bigInteger('amount')->unsigned()->comment('amount for maintenance')->nullable();
            $table->string('upload')->comment('documents for the maintenance of assets')->nullable();
            $table->string('is_asset_maintained')->comment('asset maintenance is there')->nullable;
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
        Schema::dropIfExists('asset_maintenance');
    }
}
