<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsEmailTemplateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('email_templates', function (Blueprint $table) {
            $table->string('email_footer', 2000)->comment('Body of the email template')->after('template_type_id')->nullable();
            $table->bigInteger('org_id')->nullable()->unsigned()->comment('Fk for Organisation')->after('id');
            $table->string('leave_status', 100)->nullable()->comment('Leave status')->after('email_footer');
            $table->string('request', 250)->nullable()->comment('Request email')->after('leave_status');
            $table->string('email_to', 250)->nullable()->comment('Email to')->after('request');
            $table->bigInteger('country_id')->nullable()->unsigned()->comment('Fk for Country ')->after('email_to');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
