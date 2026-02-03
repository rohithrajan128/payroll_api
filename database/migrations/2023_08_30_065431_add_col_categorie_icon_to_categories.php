<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColCategorieIconToCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('icon_name', 250)->nullable()->comment('To display categorie icon ')->after('longname');
            $table->bigInteger('org_id')->unsigned()->comment('Organisation of an employee')->nullable()->after('icon_name');
            $table->bigInteger('site_id')->unsigned()->comment('Organisation  site of an employee')->nullable()->after('org_id');
            $table->foreign('org_id')->references('id')->on('fnd_org')->onDelete('cascade');
            $table->foreign('site_id')->references('id')->on('fnd_site')->onDelete('CASCADE');
            $table->integer('is_default')->nullable()->default(0)->comment('To show Categories to all employee or particular employee');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            //
        });
    }
}
