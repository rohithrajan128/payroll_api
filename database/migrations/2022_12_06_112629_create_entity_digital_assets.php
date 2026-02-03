<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntityDigitalAssets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('entity_digital_assets', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('image');
            $table->string('alt_text');
            $table->text('description')->nullable();
            $table->date('photo_year');
            $table->string('media_url', 500)->nullable();
            $table->integer('uploaded_by')->default(1);
            $table->integer('status')->default(0);
            $table->integer('seq')->default(1);
            $table->integer('is_primary')->default(0);
            $table->json('coordinates')->nullable();
            $table->string('category')->nullable();
            $table->json('tags')->nullable();
            $table->string('filetype')->nullable();
            $table->integer('filesize')->default(0);
            $table->bigInteger('parent_id')->unsigned()->default(0);
            $table->string('owner')->nullable();
            $table->integer('on_timeline')->default(0);
            $table->integer('user_uploaded')->default(0);
            $table->double('latitude')->default(0);
            $table->double('longitude')->default(0);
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
        Schema::dropIfExists('entity_digital_assets');
    }
}
