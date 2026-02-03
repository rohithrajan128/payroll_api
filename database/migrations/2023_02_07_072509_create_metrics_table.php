<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMetricsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('metrics', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key Field');
            $table->string('short_name', 100)->comment('short name')->nullable();
            $table->string('long_name', 100)->comment('long name')->nullable();
            $table->integer('active')->comment('status for metric names')->default(1);//changed
            $table->integer('parent_id')->comment('parent id for metric values')->nullable()->default(0);
            $table->string('metric_value')->comment('Metric value')->nullable();
            $table->string('slug',1000)->comment('uniquely generated slug for organisation')->nullable();//changed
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
        Schema::dropIfExists('metrics');
    }
}
