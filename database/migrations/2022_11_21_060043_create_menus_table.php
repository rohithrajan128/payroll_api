<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id()->comment('Primary Key Field');
            $table->integer('is_header')->default(0)->comment('Is this a Main Header Menu');
            $table->string('title')->comment('Name of the Menu Title');
            $table->string('icon')->comment('Icon or Image for a Menu')->nullable();
            $table->string('href')->comment('Menu Link to navigate');
            $table->integer('parent_id')->comment('ID of the Parent Menu');
            $table->integer('seq')->comment('Sequence of the menu for Sorting');
            $table->integer('status')->default(1)->comment('Status if the record is active');
            $table->string('slug', 1000)->comment('Uniquely generated slug for system email template');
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
        Schema::dropIfExists('menus');
    }
}
