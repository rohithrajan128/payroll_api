<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePmoActivityCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pmo_activity_categories', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique ids for actividty categories');
            $table->string('category_name', 250)->comment('Category name for activity')->nullable();
            $table->string('description', 500)->comment('Description for activity categories')->nullable();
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
        Schema::dropIfExists('pmo_activity_categories');
    }
}
