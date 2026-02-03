<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_details', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for vendor details');
            $table->string('shortname',100)->comment('shortname for vendor')->nullable();
            $table->string('registered_name',200)->comment('registered name of vendor')->nullable();
            $table->string('contact_name',100)->comment('contact person number')->nullable();
            $table->string('email_id',100)->comment('unique email_id of vendor')->unique()->nullable();
            $table->string('address',250)->comment('Address of vendor')->nullable();
            $table->string('mobile',15)->comment('phone number of vendor')->nullable();
            $table->integer('active_status')->default(1)->comment('status of vendor')->nullable();
            $table->string('slug')->comment('uniquely generated slug')->nullable();
            $table->string('icon_image', 200)->comment('Icon Image Url')->nullable();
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
        Schema::dropIfExists('vendor_details');
    }
}
