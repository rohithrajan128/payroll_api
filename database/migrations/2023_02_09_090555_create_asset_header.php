<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetHeader extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_header', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for asset details');
            $table->date('purchased_date')->comment('Date of purchase')->nullable();
            $table->bigInteger('purchased_from')->unsigned()->comment('Purchased from')->nullable();
            $table->string('invoice_no',200)->comment('invoice number for the product purchased')->nullable();
            $table->bigInteger('site')->unsigned()->comment('list of site')->nullable();
            $table->bigInteger('department')->unsigned()->comment('list of department')->nullable();
            $table->string('description',500)->comment('description of product')->nullable();           
            $table->integer('status')->default(1)->comment('status of asset')->nullable();
            $table->string('slug')->comment('uniquely generated slug')->nullable();
            $table->string('invoice_attached', 200)->comment('invoice Image Url')->nullable();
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
        Schema::dropIfExists('asset_header');
    }
}
