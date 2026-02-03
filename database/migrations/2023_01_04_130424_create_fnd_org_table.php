<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFndOrgTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fnd_org', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('primary key');
            $table->string('shortname')->comment('shortname for this org')->nullable();
            $table->string('description', 500)->comment('Description for this org')->nullable();
            $table->integer('status')->nullable()->comment('Status for this Org')->default(1);
            $table->string('modifiable', 1)->comment('It is indicates Modifiable')->nullable();
            $table->string('deleted', 1)->comment('It is indicates Deleted')->nullable();
            $table->string('attribute1', 500)->comment('Attribute1 for this org')->nullable();
            $table->string('attribute2', 500)->comment('Attribute2 for this org')->nullable();
            $table->string('attribute3', 500)->comment('Attribute3 for this org')->nullable();
            $table->string('attribute4', 500)->comment('Attribute4 for this org')->nullable();
            $table->string('attribute5', 500)->comment('Attribute5 for this org')->nullable();
            $table->bigInteger('fnd_org_type_id')->unsigned()->comment('Id of FND_ORG')->nullable();
            $table->bigInteger('currency_id')->unsigned()->comment('Id of currency')->nullable();
            $table->string('franchisee', 1)->comment('Franchisee for this org')->nullable();
            $table->bigInteger('parent_id')->unsigned()->comment('Parent Id')->nullable();
            $table->string('logo', 255)->comment('logo for this org')->nullable();
            $table->string('mime_type', 255)->comment('Mime type for this org')->nullable();
            $table->string('file_name', 255)->comment('File name for this org')->nullable();
            $table->string('slug', 1000)->comment('Uniquely generated slug for organisation');

            $table->string('tax_number', 100)->comment('Tax number for this org')->nullable();
            $table->string('tax_type', 100)->comment('Tax type for this org')->nullable();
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
        Schema::dropIfExists('fnd_org');
    }
}
