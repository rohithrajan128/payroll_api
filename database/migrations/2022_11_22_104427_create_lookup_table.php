<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLookupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lookups', function (Blueprint $table) {
            $table->id()->comment('Primary Key Field');
            $table->integer('parent_id')->default(0)->comment('Parent ID of the Lookup');
            $table->string('type', 100)->comment('Type of the lookup')->nullable();
            $table->string('shortname', 100)->comment('Shortname of the Lookup');
            $table->string('longname', 500)->comment('Longname of the Lookup');
            $table->string('description', 100)->nullable()->comment('Description or other details');
            $table->string('application', 100)->nullable()->comment('Application name of the unique');
            $table->date('from_date')->comment('From date of the lookup value')->nullable();
            $table->date('to_date')->comment('To Date of the lookup value')->nullable();
            $table->integer('seq')->default(1)->comment('Sequence or sorting order for the Lookups');
            $table->string('icon', 100)->nullable()->comment('Icon or Image for the Lookup');
            $table->string('default_status', 1)->comment('Default status for generic lookup')->nullable();
            $table->integer('status')->default(1)->comment('Status if the record is active');
            $table->string('slug', 1000)->comment('Uniquely generated slug for system lookups');
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
            $table->timestamps();
        });

        DB::statement("ALTER TABLE `lookups` comment 'This table contains the details of all Lookups available'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lookups');
    }
}
