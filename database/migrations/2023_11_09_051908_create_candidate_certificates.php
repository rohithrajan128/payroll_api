<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidateCertificates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidate_certificates', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('unique ID for table');
            $table->unsignedBigInteger('candidate_id')->comment('foreign key for reruitment candidate table');
            $table->foreign('candidate_id')->references('id')->on('recruitment_candidates')->onDelete('CASCADE');
            $table->string('certification_title')->comment('certiication title')->nullable();
            $table->date('obtained_date')->format('Y-m')->comment('obtained date')->nullable();
            $table->integer('status')->default(1)->nullable()->comment('Status');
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
        Schema::dropIfExists('candidate_certificates');
    }
}
